<?php

namespace Flyokai\OauthServer\HandlerGuard;

use Amp\ByteStream\BufferException;
use Amp\Http\Server\ClientException;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use GuzzleHttp\Psr7\ServerRequest as GuzzleServerRequest;
use League\OAuth2\Server\Exception\OAuthServerException;
use Psr\Http\Message\ResponseFactoryInterface as PsrResponseFactory;
use Psr\Http\Message\ServerRequestFactoryInterface as PsrServerRequestFactory;
use Psr\Log\LoggerInterface;
use Flyokai\ApplicationCore\Http\Controller\ProtectedHandler;
use Flyokai\OauthServer\ResourceServerProvider;
use Flyokai\Misc\PsrServerAdapter;
use Flyokai\OauthServer\Repositories;

class Authorization implements \Flyokai\Application\Http\Controller\Authorization
{
    public function __construct(
        #[ServiceParameter] protected readonly ResourceServerProvider $resourceServerProvider,
        #[ServiceParameter] protected Repositories\ClientRepository $clientRepository,
        #[FactoryParameter(PsrServerAdapter::class)] protected \Closure $psrServerAdapterFactory,
        #[ServiceParameter] protected LoggerInterface $logger,
    )
    {
    }

    /**
     * @throws ClientException
     * @throws BufferException
     */
    public function isAllowed(RequestHandler $requestHandler, Request $request): bool
    {
        $psrResponseFactory = $this->psrResponseFactory();
        $psrServerRequestFactory = $this->psrServerRequestFactory();
        $psrServerAdapter = $this->psrServerAdapter($psrServerRequestFactory, $psrResponseFactory);
        $psrRequest = $psrServerAdapter->toPsrServerRequest($request);
        try {
            $psrRequest = $this->resourceServerProvider->get()->validateAuthenticatedRequest($psrRequest);
            $oauthAttributes = [];
            /**
             * oauth_access_token_id
             * oauth_client_id
             * oauth_user_id
             * oauth_scopes
             */
            foreach ($psrRequest->getAttributes() as $key => $value) {
                $oauthAttributes[$key] = $value;
                if (str_starts_with($key, 'oauth_')) {
                    $request->setAttribute($key, $value);
                }
            }
            $oauthScopes = (array)($oauthAttributes['oauth_scopes']??[]);
            /*$oauthClientId = $oauthAttributes['oauth_client_id']??null;
            if (empty($oauthScopes) && $oauthClientId) {
                $roleDto = $this->clientRepository->getClientEntity($oauthClientId)->getUserEntity()->getRoleDto();
                $oauthScopes = array_keys($roleDto->resources->resources);
            }*/
            if ($requestHandler instanceof ProtectedHandler) {
                return in_array($requestHandler->resourceId(), $oauthScopes);
            }
        } catch (OAuthServerException $exception) {
            return false;
        }
        return true;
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
