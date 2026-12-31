<?php

namespace Flyokai\OauthServer\Console\Command;

use Flyokai\Application\Console\AbstractCommand;
use Flyokai\DataMate\Helper\SelfFactory;

class ClientCreate extends AbstractCommand
{
    use SelfFactory;
    protected function configure()
    {
        $this->setName('oauth:client:create');
        $this->setHelp(<<<'EOT'
Example: oauth:client:create --name='test' identity
EOT
        );
        parent::configure();
    }
}
