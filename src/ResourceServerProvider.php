<?php

namespace Flyokai\OauthServer;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use League\OAuth2\Server\ResourceServer;
use Flyokai\ApplicationCore\Application\Config as AppConfig;
use Flyokai\OauthServer\ConfigPath as MyConfigPath;

class ResourceServerProvider
{
    public function __construct(
        #[ServiceParameter] protected Repositories\AccessTokenRepository $accessTokenRepository,
        protected AppConfig $appConfig,
    )
    {
    }

    protected ResourceServer $resourceServer;
    public function get()
    {
        if (!isset($this->resourceServer)) {
            $this->resourceServer = new ResourceServer(
                $this->accessTokenRepository,
                $this->appConfig->get(MyConfigPath::PUBLIC_KEY),
            );
        }
        return $this->resourceServer;
    }
}
