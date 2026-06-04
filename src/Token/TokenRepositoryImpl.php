<?php

namespace Flyokai\OauthServer\Token;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\MapperBuilder;
use Flyokai\ApplicationCore\Base\AbstractRepository;
use Flyokai\ApplicationCore\DB\InfraConnectionPool;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\Token;
use Flyokai\OauthServer\Dto\TokenSolid;
use Flyokai\OauthServer\Setup\TableName;

class TokenRepositoryImpl extends AbstractRepository implements TokenRepository
{
    public function __construct(
        #[ServiceParameter] InfraConnectionPool $connectionPool,
        MapperBuilder $mapperBuilder = new MapperBuilder
    ) {
        parent::__construct($connectionPool, $mapperBuilder);
    }

    public function tableName(): string
    {
        return TableName::TOKEN->value;
    }

    public function entityType(): string
    {
        return Token::entityType();
    }

    public function dtoClassName(bool $solid=false): string
    {
        return $solid ? TokenSolid::class : Token::class;
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): TokenSolid
    {
        return parent::get($entityId);
    }
}
