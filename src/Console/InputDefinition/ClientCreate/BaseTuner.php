<?php

namespace Flyokai\OauthServer\Console\InputDefinition\ClientCreate;

use Flyokai\Generic\State;
use Flyokai\Generic\Tuner;
use Flyokai\OauthServer\GrantType;
use Flyokai\SymfonyConsole\InputDefinition\DefinitionState;
use Flyokai\SymfonyConsole\InputDefinition\RequiredArgument;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputDefinition;

/**
 * @implements Tuner<InputDefinition>
 */
class BaseTuner implements Tuner
{
    public const DESCRIPTION ='description';
    public const IDENTITY ='identity';
    public const GRANT_TYPE ='grant_type';

    /**
     * @param DefinitionState $state
     * @return DefinitionState
     */
    public function tune(State $state): State
    {
        $inputDefinition = $state->get();
        $inputDefinition->addArgument(new RequiredArgument(
            name: self::IDENTITY,
            mode: InputArgument::REQUIRED,
            description: 'User username or email',
            inputRequired: true,
        ));
        $inputDefinition->addArgument(new RequiredArgument(
            name: self::GRANT_TYPE,
            mode: InputArgument::REQUIRED,
            description: 'OAuth grant type',
            inputRequired: true,
            questionAmplifiers: [
                'input' => [
                    'validator' => GrantType::validate(...)
                ],
            ],
        ));
        $inputDefinition->addArgument(new InputArgument(
            name: self::DESCRIPTION,
            mode: InputArgument::OPTIONAL,
            description: 'Client description',
            default: ''
        ));
        return $state;
    }
}
