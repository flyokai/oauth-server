<?php

namespace Flyokai\OauthServer\Client;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\Mapper\MappingError;
use Flyokai\DataMate\ValidationException;
use Flyokai\OauthServer\Dto\Client;
use Flyokai\OauthServer\Dto\ClientSolid;
use Flyokai\User\User\UserRepository;
use Flyokai\User\User\UserRepositoryImpl;
use Random\RandomException;

class ClientManagementImpl implements ClientManagement
{
    /**
     * @param ClientRepositoryImpl $repository
     * @param UserRepositoryImpl $userRepository
     */
    public function __construct(
        #[ServiceParameter] private readonly ClientRepository $repository,
        #[ServiceParameter] private readonly UserRepository $userRepository,
    )
    {
    }
    /**
     * @param array<string|int, mixed> $data
     *
     * @throws ValidationException
     * @throws RandomException
     * @throws MappingError
     */
    public function createFromInput(array $data, string $userOrEmail, string $grantType): ClientSolid
    {
        $user = $this->userRepository->get($userOrEmail);
        $data['user_id'] = $user->id();
        $data['grant_type'] = $grantType;
        $data['key'] = Client::generateUniqueIdentifier(Client::KEY_LENGTH);
        $data['secret'] = Client::generateUniqueIdentifier(Client::SECRET_LENGTH);
        /** @var Client $client */
        $client = Client::fromArray($data);
        $this->repository->save($client);

        return $this->repository->get($data['key']);
    }
}
