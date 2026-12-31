<?php

namespace Flyokai\OauthServer\Console\Command;

use Flyokai\Application\Console\AbstractCommand;
use Flyokai\DataMate\Helper\SelfFactory;

class ClientDelete extends AbstractCommand
{
    use SelfFactory;
    protected function configure()
    {
        $this->setName('oauth:client:delete');
        $this->setHelp(<<<'EOT'
Example: oauth:client:delete client_id
EOT
        );
        parent::configure();
    }
}
