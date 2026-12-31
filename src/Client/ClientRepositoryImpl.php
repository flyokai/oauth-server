<?php

namespace Flyokai\OauthServer\Client;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\MapperBuilder;
use Flyokai\ApplicationCore\Base\AbstractRepository;
use Flyokai\ApplicationCore\DB\InfraConnectionPool;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\Client;
use Flyokai\OauthServer\Dto\ClientSolid;
use Flyokai\OauthServer\Setup\TableName;

class ClientRepositoryImpl extends AbstractRepository implements ClientRepository
{
    public function __construct(
        #[ServiceParameter] InfraConnectionPool $connectionPool,
        MapperBuilder $mapperBuilder = new MapperBuilder
    ) {
        parent::__construct($connectionPool, $mapperBuilder);
    }

    public function tableName(): string
    {
        return TableName::CLIENT->value;
    }

    public function entityType(): string
    {
        return Client::entityType();
    }

    public function dtoClassName(bool $solid=false): string
    {
        return $solid ? ClientSolid::class : Client::class;
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): ClientSolid
    {
        return parent::get($entityId);
    }
}
