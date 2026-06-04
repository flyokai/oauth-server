<?php

namespace Flyokai\OauthServer\Exception;

use League\OAuth2\Server\Exception\OAuthServerException as LeagueOAuthServerException;

class EntityNotFoundException extends OAuthServerException
{
    public static function fromEntity(string $entityType, int|string|array $entityId): LeagueOAuthServerException
    {
        $entityId = is_array($entityId) ? var_export($entityId, true) : $entityId;
        $self = new self(sprintf(
            'Entity "%s" with id "%s" not found.',
            $entityType, $entityId
        ));
        return LeagueOAuthServerException::serverError('', $self);
    }
}
