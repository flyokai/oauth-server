<?php

namespace Flyokai\OauthServer\RefreshToken;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\MapperBuilder;
use Flyokai\ApplicationCore\Base\AbstractRepository;
use Flyokai\ApplicationCore\DB\InfraConnectionPool;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\RefreshToken;
use Flyokai\OauthServer\Dto\RefreshTokenSolid;
use Flyokai\OauthServer\Setup\TableName;

class RefreshTokenRepositoryImpl extends AbstractRepository implements RefreshTokenRepository
{
    public function __construct(
        #[ServiceParameter] InfraConnectionPool $connectionPool,
        MapperBuilder $mapperBuilder = new MapperBuilder
    ) {
        parent::__construct($connectionPool, $mapperBuilder);
    }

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
