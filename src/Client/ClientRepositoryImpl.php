<?php

namespace Flyokai\OauthServer\Client;

use Flyokai\Application\Base\AbstractRepository;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\Client;
use Flyokai\OauthServer\Dto\ClientSolid;
use Flyokai\OauthServer\Setup\TableName;

class ClientRepositoryImpl extends AbstractRepository implements ClientRepository
{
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
