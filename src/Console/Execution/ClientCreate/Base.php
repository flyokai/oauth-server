<?php

namespace Flyokai\OauthServer\Console\Execution\ClientCreate;

use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\Mapper\MappingError;
use Flyokai\Application\Application\AbortException;
use Flyokai\Application\Console\Execution\SymfonyContext;
use Flyokai\Generic\Execution;
use Flyokai\OauthServer\Client\ClientManagement;
use Flyokai\OauthServer\Client\ClientManagementImpl;
use Flyokai\OauthServer\Client\ClientRepository;
use Flyokai\OauthServer\Client\ClientRepositoryImpl;
use Flyokai\OauthServer\Console\InputDefinition\ClientCreate\BaseTuner as MyInputDefinition;
use Flyokai\SymfonyConsole\Input\Helper\SelectionValidator;
use Flyokai\User\User\UserRepository;
use Flyokai\User\User\UserRepositoryImpl;
use Random\RandomException;

/**
 * @implements Execution<SymfonyContext>
 */
class Base implements Execution
{
    public const SO_SKIP = 's';
    public const SO_UPDATE = 'u';
    public const SO_ABORT = 'a';
    protected SelectionValidator $soValidator;

    /**
     * @param ClientManagementImpl $manager
     * @param ClientRepositoryImpl $repository
     * @param UserRepositoryImpl $userRepository
     * @param \Closure(): SelectionValidator $selectionValidatorFactory
     * @param string $defaultSelectionAction
     */
    public function __construct(
        #[ServiceParameter] private readonly ClientManagement             $manager,
        #[ServiceParameter] private readonly ClientRepository             $repository,
        #[ServiceParameter] private readonly UserRepository               $userRepository,
        #[FactoryParameter(SelectionValidator::class)] protected \Closure $selectionValidatorFactory,
        protected string                                                  $defaultSelectionAction = self::SO_SKIP
    )
    {
        $this->soValidator = ($this->selectionValidatorFactory)([
            self::SO_SKIP => 'Skip',
            self::SO_UPDATE => 'Update',
            self::SO_ABORT => 'Abort',
        ]);
    }

    /**
     * @param SymfonyContext $context
     * @return void
     */
    public function execute(mixed $context): void
    {
        $this->_execute($context);
    }

    /**
     *
     * @throws AbortException
     * @throws MappingError
     * @throws RandomException
     */
    protected function _execute(SymfonyContext $context): void
    {
        $input = $context->input;
        $userOrEmail = $input->getArgument(MyInputDefinition::IDENTITY);
        $grantType = $input->getArgument(MyInputDefinition::GRANT_TYPE);
        $data = [
            'name' => $input->getArgument(MyInputDefinition::DESCRIPTION),
        ];
        $client = $this->manager->createFromInput($data, $userOrEmail, $grantType);
        $context->output->writeln(sprintf('Client for "%s" user created successfully:', $userOrEmail));
        $context->output->writeln(sprintf('Client Id: %s', $client->key));
        $context->output->writeln(sprintf('Client Secret: %s', $client->secret));
    }

}
