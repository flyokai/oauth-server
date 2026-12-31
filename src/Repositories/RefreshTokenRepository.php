<?php

namespace Flyokai\OauthServer\Repositories;

use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use League\OAuth2\Server\Entities\RefreshTokenEntityInterface;
use League\OAuth2\Server\Exception\OAuthServerException;
use League\OAuth2\Server\Repositories\RefreshTokenRepositoryInterface;
use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\OauthServer\Dto\RefreshToken as RefreshTokenDto;
use Flyokai\OauthServer\Entities\ClientEntity;
use Flyokai\OauthServer\Entities\RefreshTokenEntity;
use Flyokai\OauthServer\Exception\OAuthServerException as MyOAuthServerException;
use Flyokai\OauthServer\Exception\UnsupportedEntity;
use Flyokai\OauthServer\RefreshToken\RefreshTokenRepository as DbRefreshTokenRepository;
use Flyokai\OauthServer\RefreshToken\RefreshTokenRepositoryImpl as DbRefreshTokenRepositoryImpl;

class RefreshTokenRepository implements RefreshTokenRepositoryInterface
{
    /**
     * @param \Closure(): RefreshTokenEntity $refreshTokenEntityFactory
     * @param DbRefreshTokenRepositoryImpl $dbTokenRepository
     */
    public function __construct(
        #[FactoryParameter(RefreshTokenEntity::class)] protected readonly \Closure $refreshTokenEntityFactory,
        #[ServiceParameter] protected readonly DbRefreshTokenRepository            $dbTokenRepository,
    )
    {
    }

    public function persistNewRefreshToken(RefreshTokenEntityInterface $refreshTokenEntity): void
    {
        try {
            $clientEntity = $refreshTokenEntity->getAccessToken()->getClient();
            if (!$clientEntity instanceof ClientEntity) {
                throw UnsupportedEntity::fromEntity(
                    ClientEntity::class,
                    get_class($clientEntity),
                );
            }
            $tokenDto = RefreshTokenDto::fromArray([
                'identifier' => $refreshTokenEntity->getIdentifier(),
                'client_id' => $clientEntity->getClientDto()->client_id,
                'expires' => $refreshTokenEntity->getExpiryDateTime()->format('Y-m-d H:i:s'),
            ]);
            $this->dbTokenRepository->save($tokenDto);
        } catch (\Throwable $e) {
            throw MyOAuthServerException::runtimeError('Unable to persist access token.', $e);
        }
    }

    /**
     * @throws OAuthServerException
     */
    public function revokeRefreshToken(string $tokenId): void
    {
        try {
            $this->dbTokenRepository->delete($tokenId);
        } catch (EntityNotFoundException) {
        } catch (\Throwable $e) {
            throw MyOAuthServerException::runtimeError('Unable to revoke refresh token.', $e);
        }
    }

    /**
     * @throws OAuthServerException
     */
    public function isRefreshTokenRevoked(string $tokenId): bool
    {
        try {
            $tokenDto = $this->dbTokenRepository->get($tokenId);
        } catch (EntityNotFoundException) {
        } catch (\Throwable $e) {
            throw MyOAuthServerException::runtimeError('Unable to check refresh token.', $e);
        }
        return !isset($tokenDto);
    }

    public function getNewRefreshToken(): ?RefreshTokenEntityInterface
    {
        return new RefreshTokenEntity();
    }
}
