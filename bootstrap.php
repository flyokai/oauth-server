<?php

use Flyokai\OauthServer\Bootstrap\Bootstrap;
use Flyokai\Application\Bootstrap\Registry;

Registry::addModule(
    'flyokai/oauth-server',
    Bootstrap::class,
    after: ['flyokai/application','flyokai/user']
);
