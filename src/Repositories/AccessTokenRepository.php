<?php

namespace Flyokai\OauthServer\Repositories;

use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use League\OAuth2\Server\Entities\AccessTokenEntityInterface;
use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Exception\OAuthServerException;
use League\OAuth2\Server\Repositories\AccessTokenRepositoryInterface;
use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\OauthServer\Dto\Token as TokenDto;
use Flyokai\OauthServer\Entities\AccessTokenEntity;
use Flyokai\OauthServer\Entities\ClientEntity;
use Flyokai\OauthServer\Exception\OAuthServerException as MyOAuthServerException;
use Flyokai\OauthServer\Exception\UnsupportedEntity;
use Flyokai\OauthServer\Token\TokenRepository as DbTokenRepository;
use Flyokai\OauthServer\Token\TokenRepositoryImpl as DbTokenRepositoryImpl;

class AccessTokenRepository implements AccessTokenRepositoryInterface
{

    /**
     * @param \Closure(): AccessTokenEntity $accessTokenEntityFactory
     * @param DbTokenRepositoryImpl $dbTokenRepository
     */
    public function __construct(
        #[FactoryParameter(AccessTokenEntity::class)] protected readonly \Closure $accessTokenEntityFactory,
        #[ServiceParameter] protected readonly DbTokenRepository $dbTokenRepository,
    )
    {
    }

    /**
     * @param AccessTokenEntity $accessTokenEntity
     * @throws OAuthServerException
     */
    public function persistNewAccessToken(AccessTokenEntityInterface $accessTokenEntity): void
    {
        try {
            $clientEntity = $accessTokenEntity->getClient();
            if (!$clientEntity instanceof ClientEntity) {
                throw UnsupportedEntity::fromEntity(
                    ClientEntity::class,
                    get_class($clientEntity),
                );
            }
            $tokenDto = TokenDto::fromArray([
                'identifier' => $accessTokenEntity->getIdentifier(),
                'client_id' => $clientEntity->getClientDto()->client_id,
                'expires' => $accessTokenEntity->getExpiryDateTime()->format('Y-m-d H:i:s'),
            ]);
            $this->dbTokenRepository->save($tokenDto);
        } catch (\Throwable $e) {
            throw MyOAuthServerException::runtimeError('Unable to persist access token.', $e);
        }
    }

    /**
     * @throws OAuthServerException
     */
    public function revokeAccessToken($tokenId): void
    {
        try {
            $this->dbTokenRepository->delete($tokenId);
        } catch (EntityNotFoundException) {
        } catch (\Throwable $e) {
            throw MyOAuthServerException::runtimeError('Unable to revoke access token.', $e);
        }
    }

    /**
     * @throws OAuthServerException
     */
    public function isAccessTokenRevoked($tokenId): bool
    {
        try {
            $tokenDto = $this->dbTokenRepository->get($tokenId);
        } catch (EntityNotFoundException) {
        } catch (\Throwable $e) {
            throw MyOAuthServerException::runtimeError('Unable to check access token.', $e);
        }
        return !isset($tokenDto);
    }

    public function getNewToken(
        ClientEntityInterface $clientEntity,
        array                 $scopes,
        string|null           $userIdentifier = null): AccessTokenEntity
    {
        $accessToken = ($this->accessTokenEntityFactory)();

        $accessToken->setClient($clientEntity);

        foreach ($scopes as $scope) {
            $accessToken->addScope($scope);
        }

        if ($userIdentifier !== null) {
            $accessToken->setUserIdentifier((string) $userIdentifier);
        }

        return $accessToken;
    }
}
