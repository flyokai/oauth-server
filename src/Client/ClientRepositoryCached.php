<?php

namespace Flyokai\OauthServer\Client;

use Amp\Cache\Cache as AmpCache;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Misc\CachedRepositoryTrait;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\ClientSolid;

/**
 * @implements CachedRepositoryTrait<ClientSolid>
 */
class ClientRepositoryCached implements ClientRepository
{
    use CachedRepositoryTrait {
        get as traitGet;
    }

    /**
     * @param ClientRepositoryImpl $repository
     * @param AmpCache $cache
     */
    public function __construct(
        #[ServiceParameter] private ClientRepository $repository,
        private AmpCache $cache
    )
    {
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): ClientSolid
    {
        return $this->traitGet($entityId, ...$tweaks);
    }
}
