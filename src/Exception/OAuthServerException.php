<?php

namespace Flyokai\OauthServer\Exception;

use League\OAuth2\Server\Exception\OAuthServerException as LeagueOAuthServerException;

class OAuthServerException extends \Exception
{
    public static function runtimeError(string $runtimeError, ?\Throwable $previous=null): LeagueOAuthServerException
    {
        $self = new self($runtimeError, previous: $previous);
        return LeagueOAuthServerException::serverError('', $self);
    }
}
