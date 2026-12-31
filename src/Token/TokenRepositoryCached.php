<?php

namespace Flyokai\OauthServer\Token;

use Amp\Cache\Cache as AmpCache;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Misc\CachedRepositoryTrait;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\TokenSolid;

/**
 * @implements CachedRepositoryTrait<TokenSolid>
 */
class TokenRepositoryCached implements TokenRepository
{
    use CachedRepositoryTrait {
        get as traitGet;
    }

    /**
     * @param TokenRepositoryImpl $repository
     * @param AmpCache $cache
     */
    public function __construct(
        #[ServiceParameter] private TokenRepository $repository,
        private AmpCache $cache
    )
    {
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): TokenSolid
    {
        return $this->traitGet($entityId, ...$tweaks);
    }

}
