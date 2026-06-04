<?php

namespace Flyokai\OauthServer\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\Application\Bootstrap\Type\Web as TypeWeb;
use Flyokai\OauthServer\Controller;

class WebBootstrap implements ModuleBootstrap, TypeWeb
{
    public function init(RootBootstrap $rootBootstrap): void
    {
        $rootBootstrap->addDiConfigFile(__DIR__.'/../config/diconfig_web.php', $this);
        $rootBootstrap->addWebRoutes([
            ['GET', 'flyok-app/oauth/home', Controller\Home::class],
            ['POST', 'flyok-app/oauth/access_token', Controller\AccessToken::class],
        ]);
    }

    public function bootstrap(AmpApplication $application): void
    {
    }
}
