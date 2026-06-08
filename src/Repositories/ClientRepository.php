<?php

namespace Flyokai\OauthServer\Repositories;

use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\Mapper\MappingError;
use League\OAuth2\Server\Repositories\ClientRepositoryInterface;
use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\Application\Http\UrlBuilder;
use Flyokai\OauthServer\GrantType;
use Flyokai\OauthServer\Entities\ClientEntity;
use Flyokai\OauthServer\Client\ClientRepository as DbClientRepository;
use Flyokai\OauthServer\Client\ClientRepositoryImpl as  DbClientRepositoryImpl;

class ClientRepository implements ClientRepositoryInterface
{
    /**
     * @param \Closure(): ClientEntity $clientEntityFactory
     * @param DbClientRepositoryImpl $dbClientRepository
     * @param \Closure(): UrlBuilder $urlBuilderFactory
     */
    public function __construct(
        #[FactoryParameter(ClientEntity::class)] protected readonly \Closure $clientEntityFactory,
        #[ServiceParameter] protected readonly DbClientRepository $dbClientRepository,
        #[FactoryParameter(UrlBuilder::class)] protected readonly \Closure $urlBuilderFactory,
    )
    {
    }

    public function getClientEntity(string $clientIdentifier): ?ClientEntity
    {
        $client = ($this->clientEntityFactory)();
        try {
            $clientDto = $this->dbClientRepository->get($clientIdentifier);
        } catch (EntityNotFoundException|MappingError $e) {
            return null;
        }
        $client->setClientDto($clientDto);
        $client->setIdentifier($clientIdentifier);
        $client->setName('Flyokai Amp Oauth');
        $client->setRedirectUri(
            ($this->urlBuilderFactory)()->setPath('flyok-app/oauth/home')->build()
        );
        $client->setConfidential();

        return $client;
    }

    /**
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function validateClient(string $clientIdentifier, ?string $clientSecret, ?string $grantType): bool
    {
        $client = $this->getClientEntity($clientIdentifier);

        if (!$client) {
            return false;
        }

        if ($client->getClientDto()->grant_type->value !== $grantType
            && !in_array($grantType, [GrantType::REFRESH_TOKEN->value])
        ) {
            return false;
        }

        if (!hash_equals($clientSecret, $client->getClientDto()->secret)) {
            return false;
        }

        return true;
    }
}
