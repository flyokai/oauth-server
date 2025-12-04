<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use function Amp\Injector\{arguments, definitions, names, object, singleton, value};
use function Amp\Injector\{injectableFactory, compositionFactory, compositionItem};
use Flyokai\OauthServer\Client\ClientRepository;
use Flyokai\OauthServer\Client\ClientRepositoryImpl;
use Flyokai\OauthServer\Client\ClientRepositoryCached;
use Flyokai\OauthServer\Token\TokenRepository;
use Flyokai\OauthServer\Token\TokenRepositoryImpl;
use Flyokai\OauthServer\Token\TokenRepositoryCached;
use Flyokai\Application\Application\RepositoryCache;
use Flyokai\Application\Application\RepositoryContainer;
use Flyokai\OauthServer\Dto\Client as ClientDto;
use Flyokai\OauthServer\Dto\Token as TokenDto;

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addService(
        ClientRepositoryCached::class,
        singleton(object(
            ClientRepositoryCached::class,
            arguments(names()
                ->with('repository', $service(ClientRepositoryImpl::class))
                ->with('cache', object(RepositoryCache::class,
                    arguments(names()
                        ->with('entityType', value(ClientDto::entityType()))
                    )
                ))
            )
        ))
    )
    ->addService(
        TokenRepositoryCached::class,
        singleton(object(
            TokenRepositoryCached::class,
            arguments(names()
                ->with('repository', $service(TokenRepositoryImpl::class))
                ->with('cache', object(RepositoryCache::class,
                    arguments(names()
                        ->with('entityType', value(TokenDto::entityType()))
                    )
                ))
            )
        ))
    )
;

return [
    'aliases' => [
        TokenRepository::class => TokenRepositoryCached::class,
        ClientRepository::class => ClientRepositoryCached::class,
    ],

    'arguments' => [
        RepositoryContainer::class => [
            'repositories' => [
                TokenDto::entityType() => $service(TokenRepositoryCached::class),
                ClientDto::entityType() => $service(ClientRepositoryCached::class),
            ]
        ]
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
