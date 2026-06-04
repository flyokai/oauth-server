<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use function Amp\Injector\{arguments, definitions, names, object, singleton, value};
use function Amp\Injector\{injectableFactory, compositionFactory, compositionItem};
use Flyokai\OauthServer\Client\ClientRepository;
use Flyokai\OauthServer\Token\TokenRepository;
use Flyokai\OauthServer\Cluster\Repository\ClientRepository as ClusterClientRepository;
use Flyokai\OauthServer\Cluster\Repository\TokenRepository as ClusterTokenRepository;
use Flyokai\Application\Application\RepositoryContainer;
use Flyokai\OauthServer\Dto\Client as ClientDto;
use Flyokai\OauthServer\Dto\Token as TokenDto;

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addService(ClusterClientRepository::class, singleton(object(ClusterClientRepository::class)))
    ->addService(ClusterTokenRepository::class, singleton(object(ClusterTokenRepository::class)))
;

return [
    'aliases' => [
        ClientRepository::class => ClusterClientRepository::class,
        TokenRepository::class => ClusterTokenRepository::class,
    ],

    'arguments' => [
        RepositoryContainer::class => [
            'repositories' => [
                ClientDto::entityType() => $service(ClusterClientRepository::class),
                TokenDto::entityType() => $service(ClusterTokenRepository::class),
            ]
        ]
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
