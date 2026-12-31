<?php

namespace Flyokai\OauthServer\Repositories;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Entities\ScopeEntityInterface;
use League\OAuth2\Server\Repositories\ScopeRepositoryInterface;
use Flyokai\OauthServer\Dto\ScopeEntity;
use Flyokai\Application\Acl\AclProvider;
use Flyokai\OauthServer\Entities\ClientEntity;
use Flyokai\OauthServer\Exception\UnsupportedEntity;

class ScopeRepository implements ScopeRepositoryInterface
{
    public function __construct(
        #[ServiceParameter] protected AclProvider $aclProvider
    )
    {
    }

    /**
     * {@inheritdoc}
     */
    public function getScopeEntityByIdentifier(string $identifier): ?ScopeEntityInterface
    {
        if ($this->aclProvider->get()->hasResource($identifier) === false) {
            return null;
        }

        $scope = new ScopeEntity();
        $scope->setIdentifier($identifier);

        return $scope;
    }

    /**
     * @param ScopeEntity[] $scopes
     * @return ScopeEntity[]
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function finalizeScopes(
        array $scopes,
        string $grantType,
        ClientEntityInterface $clientEntity,
        string|null $userIdentifier = null,
        ?string $authCodeId = null
    ): array {
        if (!$clientEntity instanceof ClientEntity) {
            throw UnsupportedEntity::fromEntity(
                ClientEntity::class,
                get_class($clientEntity),
            );
        }
        $roleDto = $clientEntity->getUserEntity()->getRoleDto();
        $scopeIds = array_map(fn ($scope) => $scope->getIdentifier(), $scopes);
        $acl = $this->aclProvider->get();
        $finalScopes = [];
        foreach ($acl->getResources() as $resource) {
            if ($acl->isAllowed($roleDto->name, $resource)) {
                if (empty($scopeIds) || in_array($resource, $scopeIds)) {
                    $__s = new ScopeEntity();
                    $__s->setIdentifier($resource);
                    $finalScopes[] = $__s;
                }
            }
        }
        return $finalScopes;
    }
}
