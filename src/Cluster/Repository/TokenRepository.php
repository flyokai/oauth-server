<?php

namespace Flyokai\OauthServer\Cluster\Repository;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Cluster\Repository\RepositoryTrait;
use Flyokai\Application\Cluster\Worker\Channel\MessageHandler as WorkerMessageHandler;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\Token;
use Flyokai\OauthServer\Dto\TokenSolid;

class TokenRepository implements \Flyokai\OauthServer\Token\TokenRepository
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
        return Token::entityType();
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): TokenSolid
    {
        return $this->traitGet($entityId, ...$tweaks);
    }
}
