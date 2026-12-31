<?php

namespace Flyokai\OauthServer\Console\Execution\ClientDelete;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Console\Execution\SymfonyContext;
use Flyokai\Generic\Execution;
use Flyokai\OauthServer\Client\ClientRepository;
use Flyokai\OauthServer\Client\ClientRepositoryImpl;
use Flyokai\OauthServer\Console\InputDefinition\ClientDelete\BaseTuner as MyInputDefinition;

/**
 * @implements Execution<SymfonyContext>
 */
class Base implements Execution
{
    /**
     * @param ClientRepositoryImpl $repository
     */
    public function __construct(
        #[ServiceParameter] private ClientRepository $repository,
    )
    {
    }

    /**
     * @param SymfonyContext $context
     * @return void
     */
    public function execute(mixed $context): void
    {
        $this->_execute($context);
    }

    protected function _execute(SymfonyContext $context): void
    {
        $clientId = $context->input->getArgument(MyInputDefinition::CLIENT_ID);
        $this->repository->delete($clientId);
        $context->output->writeln(sprintf('The client "%s" deleted successfully.', $clientId));
    }

}
