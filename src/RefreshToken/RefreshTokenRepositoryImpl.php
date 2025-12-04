<?php

namespace Flyokai\OauthServer\RefreshToken;

use Flyokai\Application\Base\AbstractRepository;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\RefreshToken;
use Flyokai\OauthServer\Dto\RefreshTokenSolid;
use Flyokai\OauthServer\Setup\TableName;

class RefreshTokenRepositoryImpl extends AbstractRepository implements RefreshTokenRepository
{
    public function tableName(): string
    {
        return TableName::REFRESH_TOKEN->value;
    }

    public function entityType(): string
    {
        return RefreshToken::entityType();
    }

    public function dtoClassName(bool $solid=false): string
    {
        return $solid ? RefreshTokenSolid::class : RefreshToken::class;
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): RefreshTokenSolid
    {
        return parent::get($entityId);
    }
}
