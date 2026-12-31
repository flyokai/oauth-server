<?php

namespace Flyokai\OauthServer\Console\Input\ClientCreate;

use Flyokai\Generic\State;
use Flyokai\Generic\Tuner;
use Flyokai\OauthServer\Console\InputDefinition\ClientCreate\BaseTuner as MyInputDefinition;
use Flyokai\SymfonyConsole\Input\InputOptionException;
use Flyokai\SymfonyConsole\Input\InputState;
use Symfony\Component\Console\Input\InputInterface;

/**
 * @implements Tuner<InputInterface>
 */
class BaseTuner
{
    /**
     * @param InputState $state
     * @return InputState
     */
    public function tune(State $state): InputState
    {
        $state = $this->tuneOptions($state);
        $state = $this->tuneArguments($state);

        return $state;
    }

    /**
     * @param InputState $state
     * @return InputState
     *
     * @throws InputOptionException
     */
    protected function tuneOptions(State $state): InputState
    {
        $inputRequired = [
        ];
        $state->getRequiredOptionHandler()->handleOptions($inputRequired);
        return $state;
    }

    /**
     * @param InputState $state
     * @return InputState
     */
    protected function tuneArguments(State $state): InputState
    {
        $requiredArguments = [
            MyInputDefinition::IDENTITY,
            MyInputDefinition::GRANT_TYPE,
        ];
        $state->getRequiredArgumentHandler()->handleArguments($requiredArguments);
        return $state;
    }
}
