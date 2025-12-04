<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use Flyokai\OauthServer\Controller;
use function Amp\Injector\object;
use Flyokai\Application\Http\Controller\Authorization as ControllerAuth;
use Flyokai\OauthServer\HandlerGuard\Authorization as HandlerGuardAuth;

$diConfig = $rootBootstrap->getDiConfig();

return [
    'aliases' => [
        ControllerAuth::class => HandlerGuardAuth::class,
    ],

    'arguments' => [
    ],

    'definitions' => [
        Controller\Home::class => object(Controller\Home::class),
        Controller\AccessToken::class => object(Controller\AccessToken::class),
    ],

    'runtimeDefinitions' => [
    ]
];
