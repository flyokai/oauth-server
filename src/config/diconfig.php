<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use function Amp\Injector\{arguments, compositionFactory, names, object, singleton};
use Flyokai\OauthServer\Client\ClientManagement;
use Flyokai\OauthServer\Client\ClientManagementImpl;
use Flyokai\OauthServer\Client\ClientRepository;
use Flyokai\OauthServer\Client\ClientRepositoryImpl;
use Flyokai\OauthServer\Token\TokenRepository;
use Flyokai\OauthServer\Token\TokenRepositoryImpl;
use Flyokai\OauthServer\RefreshToken\RefreshTokenRepository;
use Flyokai\OauthServer\RefreshToken\RefreshTokenRepositoryImpl;
use League\OAuth2\Server\Repositories as LeagueRepositories;
use Flyokai\OauthServer\Repositories;
use Flyokai\Application\Application\RepositoryContainer;
use Flyokai\OauthServer\Dto\Client as ClientDto;
use Flyokai\OauthServer\Dto\Token as TokenDto;


$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addService(ClientRepositoryImpl::class, singleton(object(ClientRepositoryImpl::class)))
    ->addService(ClientManagementImpl::class, singleton(object(ClientManagementImpl::class)))
    ->addService(TokenRepositoryImpl::class, singleton(object(TokenRepositoryImpl::class)))
    ->addService(RefreshTokenRepositoryImpl::class, singleton(object(RefreshTokenRepositoryImpl::class)))
;

return [
    'aliases' => [
        ClientManagement::class => ClientManagementImpl::class,
        ClientRepository::class => ClientRepositoryImpl::class,
        TokenRepository::class => TokenRepositoryImpl::class,
        RefreshTokenRepository::class => RefreshTokenRepositoryImpl::class,
        LeagueRepositories\UserRepositoryInterface::class => Repositories\UserRepository::class,
        LeagueRepositories\AccessTokenRepositoryInterface::class  => Repositories\AccessTokenRepository::class,
        LeagueRepositories\ClientRepositoryInterface::class => Repositories\ClientRepository::class,
        LeagueRepositories\RefreshTokenRepositoryInterface::class => Repositories\RefreshTokenRepository::class,
        LeagueRepositories\ScopeRepositoryInterface::class => Repositories\ScopeRepository::class,
    ],

    'arguments' => [
        RepositoryContainer::class => [
            'repositories' => [
                TokenDto::entityType() => $service(TokenRepositoryImpl::class),
                ClientDto::entityType() => $service(ClientRepositoryImpl::class),
            ]
        ]
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
