<?php

namespace Flyokai\OauthServer\Repositories;

use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\Mapper\MappingError;
use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Entities\UserEntityInterface;
use League\OAuth2\Server\Repositories\UserRepositoryInterface;
use Flyokai\Application\Application\Crypt\Hash as CryptHash;
use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\OauthServer\Entities\UserEntity;
use Flyokai\User\User\UserRepository as DbUserRepository;
use Flyokai\User\User\UserRepositoryImpl as DbUserRepositoryImpl;
use Flyokai\OauthServer\Exception\EntityNotFoundException as OAuthEntityNotFoundException;

class UserRepository implements UserRepositoryInterface
{
    /**
     * @param \Closure(): UserEntity $userEntityFactory
     * @param DbUserRepositoryImpl $dbRepository
     * @param CryptHash $cryptHash
     */
    public function __construct(
        #[FactoryParameter(UserEntity::class)] protected readonly \Closure $userEntityFactory,
        #[ServiceParameter] private readonly DbUserRepository              $dbRepository,
        #[ServiceParameter] private readonly CryptHash                     $cryptHash,
    )
    {
    }

    /**
     * @return UserEntity|null
     * @throws MappingError
     */
    public function getUserEntityByUserCredentials(
        string $username,
        string $password,
        string $grantType,
        ClientEntityInterface $clientEntity
    ): ?UserEntityInterface {
        try {
            $userDto = $this->dbRepository->get($username);
        } catch (EntityNotFoundException $e) {
            return null;
        }
        if (!$this->cryptHash->isHashValid($password, $userDto->password_hash)) {
            return null;
        }

        return ($this->userEntityFactory)()->setUserDto($userDto);
    }

    /**
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function getEntityByIdentifier(string|int $identifier): UserEntity
    {
        try {
            $userDto = $this->dbRepository->get($identifier);
        } catch (EntityNotFoundException|MappingError $e) {
            throw OAuthEntityNotFoundException::fromEntity(UserEntity::TYPE, $identifier);
        }
        return ($this->userEntityFactory)()->setUserDto($userDto);
    }
}
