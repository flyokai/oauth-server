<?php

namespace Flyokai\OauthServer\Cluster\Repository;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Cluster\Repository\RepositoryTrait;
use Flyokai\Application\Cluster\Worker\Channel\MessageHandler as WorkerMessageHandler;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\Client;
use Flyokai\OauthServer\Dto\ClientSolid;

class ClientRepository implements \Flyokai\OauthServer\Client\ClientRepository
{
    use RepositoryTrait {
        get as traitGet;
    }

    public function __construct(
        #[ServiceParameter] private WorkerMessageHandler $messageHandler
    )
    {
    }

    public function entityType(): string
    {
        return Client::entityType();
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): ClientSolid
    {
        return $this->traitGet($entityId, ...$tweaks);
    }
}
