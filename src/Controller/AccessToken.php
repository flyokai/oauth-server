<?php

namespace Flyokai\OauthServer\Controller;

use Amp\ByteStream\BufferException;
use Amp\Http\Server\ClientException;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Http\Server\Response;
use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use GuzzleHttp\Psr7\ServerRequest as GuzzleServerRequest;
use League\OAuth2\Server\Exception\OAuthServerException;
use Psr\Http\Message\ResponseFactoryInterface as PsrResponseFactory;
use Psr\Http\Message\ServerRequestFactoryInterface as PsrServerRequestFactory;
use Psr\Log\LoggerInterface;
use Flyokai\Application\Http\Controller\GuestHandler;
use Flyokai\OauthServer\AuthorizationServerProvider;
use Flyokai\OauthServer\GrantType;
use Flyokai\Misc\PsrServerAdapter;

class AccessToken implements RequestHandler, GuestHandler
{
    /**
     * @param \Closure(PsrServerRequestFactory, PsrResponseFactory): PsrServerAdapter $psrServerAdapterFactory
     */
    public function __construct(
        #[ServiceParameter] protected AuthorizationServerProvider $authorizationServerProvider,
        #[FactoryParameter(PsrServerAdapter::class)] protected \Closure $psrServerAdapterFactory,
        #[ServiceParameter] protected LoggerInterface $logger,
    )
    {
    }

    /**
     * @throws ClientException
     * @throws BufferException
     */
    public function handleRequest(Request $request): Response
    {
        // Debug instrumentation — added to catch the periodic OAuth-handler stall we saw on
        // 2026-05-11 where every accepted connection logged "Handling requests" but no response
        // ever came back. Logs entry, exit (with elapsed ms), and fires a "still pending" warning
        // after 5s if exit never arrives. The Fiber id lets us correlate with LinkPool diagnostics.
        $fiberId = \Fiber::getCurrent() !== null ? spl_object_id(\Fiber::getCurrent()) : 0;
        $startedAt = microtime(true);
        $stillPending = true;
        $this->logger->info(sprintf(
            '[oauth-access-token] ENTER fiber=%d pid=%d',
            $fiberId,
            getmypid(),
        ));
        $stuckTimerId = \Revolt\EventLoop::delay(5.0, function () use ($fiberId, $startedAt, &$stillPending) {
            if ($stillPending) {
                $this->logger->warning(sprintf(
                    '[oauth-access-token] STILL_PENDING fiber=%d elapsed=%.2fs',
                    $fiberId,
                    microtime(true) - $startedAt,
                ));
            }
        });

        \Flyokai\Misc\ProfilerFacade::enable();
        $psrResponseFactory = $this->psrResponseFactory();
        $psrServerRequestFactory = $this->psrServerRequestFactory();
        $psrServerAdapter = $this->psrServerAdapter($psrServerRequestFactory, $psrResponseFactory);
        $psrRequest = $psrServerAdapter->toPsrServerRequest($request);
        $psrResponse = $psrResponseFactory->createResponse();
        try {
            $authServer = $this->authorizationServerProvider->get(
                GrantType::CLIENT_CREDENTIALS,
                GrantType::PASSWORD,
                GrantType::REFRESH_TOKEN,
            );
            $psrResponse = $authServer->respondToAccessTokenRequest($psrRequest, $psrResponse);
        } catch (OAuthServerException $exception) {
            $this->logger->error(($exception->getPrevious()??$exception)->getMessage());
            $this->logger->debug(($exception->getPrevious()??$exception)->__toString());
            $psrResponse = $exception->generateHttpResponse($psrResponse);
        } catch (\Exception $exception) {
            $this->logger->critical($exception->getMessage());
            $this->logger->debug($exception->__toString());
            $body = \GuzzleHttp\Psr7\Utils::streamFor($exception->getMessage());
            $psrResponse = $psrResponse->withStatus(500)->withBody($body);
        }
        $response = $psrServerAdapter->fromPsrServerResponse($psrResponse, $request);
        \Flyokai\Misc\ProfilerFacade::clear();
        \Flyokai\Misc\ProfilerFacade::disable();

        $stillPending = false;
        \Revolt\EventLoop::cancel($stuckTimerId);
        $this->logger->info(sprintf(
            '[oauth-access-token] EXIT fiber=%d elapsed=%.2fms status=%d',
            $fiberId,
            (microtime(true) - $startedAt) * 1000,
            $psrResponse->getStatusCode(),
        ));
        return $response;
    }

    public function psrServerAdapter(
        PsrServerRequestFactory $psrServerRequestFactory,
        PsrResponseFactory $psrResponseFactory
    ): PsrServerAdapter
    {
        return ($this->psrServerAdapterFactory)($psrServerRequestFactory, $psrResponseFactory);
    }

    public function psrServerRequestFactory(): PsrServerRequestFactory
    {
        return new class implements PsrServerRequestFactory {
            public function createServerRequest(string $method, $uri, array $serverParams = []): GuzzleServerRequest
            {
                return new GuzzleServerRequest($method, $uri);
            }
        };
    }

    public function psrResponseFactory(): PsrResponseFactory
    {
        return new class implements PsrResponseFactory {
            public function createResponse(int $code = 200, string $reasonPhrase = ''): GuzzleResponse
            {
                return new GuzzleResponse($code, reason: $reasonPhrase);
            }
        };
    }
}
