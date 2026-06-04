<?php

namespace Flyokai\OauthServer\Controller;

use Amp\Http\HttpStatus;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Http\Server\Response;
use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use GuzzleHttp\Psr7\ServerRequest as GuzzleServerRequest;
use Psr\Http\Message\RequestFactoryInterface as PsrRequestFactory;
use Flyokai\Application\Http\Controller\GuestHandler;
use Flyokai\ApplicationCore\Http\Controller\ProtectedHandler;
use Flyokai\Misc\PsrServerAdapter;
use Psr\Http\Message\ServerRequestFactoryInterface as PsrServerRequestFactory;
use Psr\Http\Message\ResponseFactoryInterface as PsrResponseFactory;

class Home implements RequestHandler, ProtectedHandler
{
    /**
     * @param \Closure(PsrServerRequestFactory, PsrResponseFactory): PsrServerAdapter $psrServerAdapterFactory
     */
    public function __construct(
        #[FactoryParameter(PsrServerAdapter::class)] protected \Closure $psrServerAdapterFactory,
    )
    {
    }

    public function handleRequest(Request $request): Response
    {
        $psrServerAdapter = ($this->psrServerAdapterFactory)(
            new class implements PsrServerRequestFactory {
                public function createServerRequest(string $method, $uri, array $serverParams = []): GuzzleServerRequest
                {
                    return new GuzzleServerRequest($method, $uri);
                }
            },
            new class implements PsrResponseFactory {
                public function createResponse(int $code = 200, string $reasonPhrase = ''): GuzzleResponse
                {
                    return new GuzzleResponse($code, reason: $reasonPhrase);
                }
            }
        );
        return new Response(
            status: HttpStatus::OK,
            headers: ['content-type' => 'text/plain'],
            body: "OAuth Home",
        );
    }

    public function resourceId(): string
    {
        return 'oauth';
    }
}
