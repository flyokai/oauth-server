<?php

namespace Flyokai\OauthServer\Console\InputDefinition\ClientDelete;

use Flyokai\Generic\State;
use Flyokai\Generic\Tuner;
use Flyokai\SymfonyConsole\InputDefinition\DefinitionState;
use Flyokai\SymfonyConsole\InputDefinition\RequiredArgument;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputDefinition;

/**
 * @implements Tuner<InputDefinition>
 */
class BaseTuner implements Tuner
{
    public const CLIENT_ID ='client_id';

    /**
     * @param DefinitionState $state
     * @return DefinitionState
     */
    public function tune(State $state): State
    {
        $inputDefinition = $state->get();
        $inputDefinition->addArgument(new RequiredArgument(
            name: self::CLIENT_ID,
            mode: InputArgument::REQUIRED,
            description: 'Client ID',
            inputRequired: true,
        ));
        return $state;
    }
}
