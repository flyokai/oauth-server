<?php

namespace Flyokai\OauthServer\Entities;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Entities\Traits\ClientTrait;
use Flyokai\Application\Application\Crypt\Hash as CryptHash;
use Flyokai\Application\Application\Crypt\HashImpl as CryptHashImpl;
use Flyokai\OauthServer\Exception\OAuthServerException;
use Flyokai\OauthServer\Dto\ClientSolid;
use Flyokai\OauthServer\Repositories;
use League\OAuth2\Server\Repositories as LeagueRepositories;

class ClientEntity implements ClientEntityInterface
{
    use EntityTrait;
    use ClientTrait;

    const TYPE = 'ClientEntity';

    /**
     * @param Repositories\UserRepository $userRepository
     * @param CryptHashImpl $cryptHash
     */
    public function __construct(
        #[ServiceParameter] private readonly LeagueRepositories\UserRepositoryInterface  $userRepository,
        #[ServiceParameter] private readonly CryptHash                                   $cryptHash,
    )
    {
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setRedirectUri(string $uri): void
    {
        $this->redirectUri = $uri;
    }

    public function setConfidential(): void
    {
        $this->isConfidential = true;
    }

    protected ?ClientSolid $clientDto = null;

    public function setClientDto(ClientSolid $clientDto): self
    {
        $this->clientDto = $clientDto;
        return $this;
    }

    /**
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function getClientDto(): ClientSolid
    {
        if (null === $this->clientDto) {
            throw OAuthServerException::runtimeError(sprintf(
                '"%s::%s" is undefined',
                static::class, 'userDto'
            ));
        }
        return $this->clientDto;
    }

    protected ?UserEntity $userEntity = null;

    /**
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function getUserEntity(): UserEntity
    {
        if (null === $this->userEntity) {
            $this->userEntity = $this->userRepository->getEntityByIdentifier(
                $this->getClientDto()->user_id
            );
        }
        return $this->userEntity;
    }
}
