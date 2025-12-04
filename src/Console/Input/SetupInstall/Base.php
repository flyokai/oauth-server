<?php

namespace Flyokai\OauthServer\Console\Input\SetupInstall;

use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Flyokai\Generic\State;
use Flyokai\Generic\Tuner;
use Flyokai\OauthServer\Console\InputDefinition\SetupInstall\Base as MyInputDefinition;
use Flyokai\SymfonyConsole\Input\Helper\FilesystemOptionHandler;
use Flyokai\SymfonyConsole\Input\InputState;
use Symfony\Component\Console\Input\InputInterface;

/**
 * @implements Tuner<InputInterface>
 */
class Base implements Tuner
{
    /**
     * @param \Closure(InputState): FilesystemOptionHandler $filesystemOptionHandlerFactory
     */
    public function __construct(
        #[FactoryParameter(FilesystemOptionHandler::class)] protected \Closure $filesystemOptionHandlerFactory
    )
    {
    }
    /**
     * @param InputState $state
     * @return InputState
     */
    public function tune(State $state): InputState
    {
        $filesystemOptionHandler = ($this->filesystemOptionHandlerFactory)($state);
        $files = [
            MyInputDefinition::PRIVATE_KEY,
            MyInputDefinition::PUBLIC_KEY
        ];
        $filesystemOptionHandler->handleFileOptions($files);
        return $state;
    }
}
