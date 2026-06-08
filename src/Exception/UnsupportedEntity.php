<?php

namespace Flyokai\OauthServer\Exception;

use League\OAuth2\Server\Exception\OAuthServerException as LeagueOAuthServerException;

class UnsupportedEntity extends OAuthServerException
{
    public static function fromEntity(string $expected, string $provided): LeagueOAuthServerException
    {
        $self = new self(sprintf(
            'Unsupported entity: expected "%s" provided "%s".',
            $expected, $provided
        ));
        return LeagueOAuthServerException::serverError('', $self);
    }
}
