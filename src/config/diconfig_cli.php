<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use function Amp\Injector\{arguments, definitions, names, object, singleton, value};
use function Amp\Injector\{injectableFactory, compositionFactory, compositionItem};
use Flyokai\OauthServer\Console\Command\ClientCreate as ClientCreateCommand;
use Flyokai\OauthServer\Console\Command\ClientDelete as ClientDeleteCommand;
use Flyokai\OauthServer\Console\InputDefinition\ClientCreate\BaseTuner as ClientCreateDefinitionBaseTuner;
use Flyokai\OauthServer\Console\Input\ClientCreate\BaseTuner as ClientCreateInputBaseTuner;
use Flyokai\OauthServer\Console\Execution\ClientCreate\Base as ClientCreateExecutionBase;
use Flyokai\OauthServer\Console\InputDefinition\ClientDelete\BaseTuner as ClientDeleteDefinitionBaseTuner;
use Flyokai\OauthServer\Console\Execution\ClientDelete\Base as ClientDeleteExecutionBase;

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addCommandDefinitions('command:oauth-client-create', ClientCreateCommand::class)
    ->addCommandDefinitions('command:oauth-client-delete', ClientDeleteCommand::class)
;

return [
    'aliases' => [
    ],

    'arguments' => [
        'cli:command:loader' => [
            'commands' => [
                'oauth:client:create' => $definition('command:oauth-client-create'),
                'oauth:client:delete' => $definition('command:oauth-client-delete'),
            ]
        ],
        'command:oauth-client-create:definition:tuner' => [
            'items' => [
                'base' => compositionItem(object(ClientCreateDefinitionBaseTuner::class)),
            ]
        ],
        'command:oauth-client-create:input:tuner' => [
            'items' => [
                'base' => compositionItem(object(ClientCreateInputBaseTuner::class)),
            ]
        ],
        'command:oauth-client-create:execution' => [
            'items' => [
                'base' => compositionItem(object(ClientCreateExecutionBase::class)),
            ]
        ],
        'command:oauth-client-delete:definition:tuner' => [
            'items' => [
                'base' => compositionItem(object(ClientDeleteDefinitionBaseTuner::class)),
            ]
        ],
        'command:oauth-client-delete:execution' => [
            'items' => [
                'base' => compositionItem(object(ClientDeleteExecutionBase::class)),
            ]
        ],
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
