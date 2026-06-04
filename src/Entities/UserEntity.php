<?php

namespace Flyokai\OauthServer\Entities;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\Mapper\MappingError;
use League\OAuth2\Server\Entities\UserEntityInterface;
use Flyokai\Application\Dto\Acl\RoleSolid;
use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\OauthServer\Exception\EntityNotFoundException as OAuthEntityNotFoundException;
use Flyokai\OauthServer\Exception\OAuthServerException;
use Flyokai\User\Dto\UserSolid;
use Flyokai\Application\Acl\RoleRepository;
use Flyokai\Application\Acl\RoleRepositoryImpl;

class UserEntity implements UserEntityInterface
{
    const TYPE = 'UserEntity';

    /**
     * @param RoleRepositoryImpl $dbRoleRepository
     */
    public function __construct(
        #[ServiceParameter] private readonly RoleRepository $dbRoleRepository,
    )
    {
    }

    /**
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function getIdentifier(): string
    {
        return $this->getUserDto()->user_id;
    }

    protected ?UserSolid $userDto = null;

    /**
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function setUserDto(UserSolid $userDto): self
    {
        $this->userDto = $userDto;
        try {
            $roleDto = $this->dbRoleRepository->get($userDto->role_id);
        } catch (EntityNotFoundException|MappingError $e) {
            throw OAuthServerException::runtimeError(sprintf(
                'Cannot find scopes provider for "%s" identified by "%s"',
                self::TYPE, $this->getIdentifier()
            ));
        }
        $this->setRoleDto($roleDto);
        return $this;
    }

    /**
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function getUserDto(): UserSolid
    {
        if (null === $this->userDto) {
            throw OAuthServerException::runtimeError(sprintf(
                '"%s::%s" is undefined',
                static::class, 'userDto'
            ));
        }
        return $this->userDto;
    }

    protected ?RoleSolid $roleDto = null;

    public function setRoleDto(RoleSolid $roleDto): self
    {
        $this->roleDto = $roleDto;
        return $this;
    }

    /**
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function getRoleDto(): RoleSolid
    {
        if (null === $this->roleDto) {
            throw OAuthServerException::runtimeError(sprintf(
                '"%s::%s" is undefined',
                static::class, 'roleDto'
            ));
        }
        return $this->roleDto;
    }

}
