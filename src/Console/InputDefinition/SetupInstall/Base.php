<?php

namespace Flyokai\OauthServer\Console\InputDefinition\SetupInstall;

use Flyokai\ApplicationCore\Application\Config as AppConfig;
use Flyokai\Generic\State;
use Flyokai\Generic\Tuner;
use Flyokai\OauthServer\ConfigPath as MyConfigPath;
use Flyokai\SymfonyConsole\Input\Helper\CryptKeyValidator;
use Flyokai\SymfonyConsole\InputDefinition\DefinitionState;
use Flyokai\SymfonyConsole\InputDefinition\FileOption;
use Symfony\Component\Console\Input\InputDefinition;
use Symfony\Component\Console\Input\InputOption;

/**
 * @implements Tuner<InputDefinition>
 */
class Base implements Tuner
{
    public const PRIVATE_KEY = 'oauth-private-key';
    public const PUBLIC_KEY = 'oauth-public-key';

    public function __construct(
        protected AppConfig $appConfig,
    )
    {
    }

    /**
     * @param DefinitionState $state
     * @return DefinitionState
     */
    public function tune(State $state): State
    {
        $inputDefinition = $state->get();
        $inputDefinition->addOption(new FileOption(
            name: self::PRIVATE_KEY,
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'OAuth private key file path',
            default: false,
            backupValue: $this->appConfig->get(MyConfigPath::PRIVATE_KEY),
            questionAmplifiers: [
                'input' => ['validator' => (new CryptKeyValidator)->validate(...)],
            ],
            shouldExist: true
        ));
        $inputDefinition->addOption(new FileOption(
            name: self::PUBLIC_KEY,
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'OAuth public key file path',
            default: false,
            backupValue: $this->appConfig->get(MyConfigPath::PUBLIC_KEY),
            questionAmplifiers: [
                'input' => ['validator' => (new CryptKeyValidator)->validate(...)],
            ],
            shouldExist: true
        ));
        return $state;
    }
}
