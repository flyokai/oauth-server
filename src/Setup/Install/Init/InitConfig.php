<?php

namespace Flyokai\OauthServer\Setup\Install\Init;

use Flyokai\Application\Application\Config as AppConfig;
use Flyokai\Application\Application\Config\ConfigPile as AppConfigPile;
use Flyokai\OauthServer\ConfigPath as MyConfigPath;
use Flyokai\OauthServer\Console\InputDefinition\SetupInstall\Base as MyInputDefinition;
use Flyokai\Application\Setup\AbstractStep;
use Flyokai\Application\Setup\Context;

class InitConfig extends AbstractStep
{
    /**
     * @param AppConfigPile $appConfig
     */
    public function __construct(
        protected AppConfig $appConfig
    )
    {
    }

    protected function _execute(Context $context): void
    {
        $input = $context->getInput();

        $configInputOptions = [
            MyInputDefinition::PRIVATE_KEY => MyConfigPath::PRIVATE_KEY,
            MyInputDefinition::PUBLIC_KEY => MyConfigPath::PUBLIC_KEY
        ];

        foreach ($configInputOptions as $optionName => $cfgPath) {
            $this->appConfig->set($cfgPath, (string)$input->getOption($optionName));
        }
    }
}
