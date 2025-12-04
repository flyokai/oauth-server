<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use Flyokai\Application\Setup\StepContainer;
use Amp\Injector\Composition\CompositionOrdered;
use function Amp\Injector\{arguments, compositionFactory, definitions, names, object, singleton, value, compositionItem};
use Flyokai\OauthServer\Setup\Install\Db\OAuthTables as InstallDbOAuthTables;
use Flyokai\OauthServer\Console\InputDefinition\SetupInstall\Base as InstallOAuthBaseDefinitionTuner;
use Flyokai\OauthServer\Console\Input\SetupInstall\Base as InstallOAuthBaseInputTuner;
use Flyokai\OauthServer\Setup\Install\Init\InitConfig as InstallOAuthInitConfig;

$currentPackage = $rootBootstrap->currentPackage();

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addSetupDbPackageStep($currentPackage)
;

return [
    'aliases' => [
    ],

    'arguments' => [
        'command:install:definition:tuner' => [
            'items' => [
                'oauth-base' => compositionItem(object(InstallOAuthBaseDefinitionTuner::class)),
            ]
        ],
        'command:install:input:tuner' => [
            'items' => [
                'oauth-base' => compositionItem(object(InstallOAuthBaseInputTuner::class)),
            ]
        ],
        "install:db:$currentPackage" => [
            'steps' => [
                'oauthTables' => compositionItem(object(InstallDbOAuthTables::class)),
            ]
        ],
        'install:init' => [
            'steps' => [
                'oauthInitConfig' => compositionItem(
                    object(InstallOAuthInitConfig::class),
                    after: ['initConfig']
                ),
            ]
        ],
        /*"upgrade:db:$currentPackage" => [
            'steps' => [
            ]
        ]*/
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
