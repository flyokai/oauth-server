<?php

namespace Flyokai\OauthServer\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\Application\Bootstrap\Type\Web as TypeWeb;
use Flyokai\Application\Http\RouterBuilder;
use Flyokai\OauthServer\Controller;

class WebBootstrap implements ModuleBootstrap, TypeWeb
{
    public function init(RootBootstrap $rootBootstrap): void
    {
        $rootBootstrap->addDiConfigFile(__DIR__.'/../config/diconfig_web.php', $this);
    }

    public function bootstrap(AmpApplication $application): void
    {
        $container = $application->getContainer();
        $routes = [
            ['GET', 'flyok-app/oauth/home', $container->get(Controller\Home::class)],
            ['POST', 'flyok-app/oauth/access_token', $container->get(Controller\AccessToken::class)],
        ];

        /** @var RouterBuilder $routerBuilder */
        $routerBuilder = $container->get('httpRouterBuilder:default');

        foreach ($routes as $route) {
            $routerBuilder->addRoute(...$route);
        }
    }
}
