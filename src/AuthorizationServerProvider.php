<?php

namespace Flyokai\OauthServer;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use DateInterval;
use League\OAuth2\Server\AuthorizationServer;
use League\OAuth2\Server\Exception\OAuthServerException;
use League\OAuth2\Server\Grant\ClientCredentialsGrant;
use League\OAuth2\Server\Grant\GrantTypeInterface;
use League\OAuth2\Server\Grant\PasswordGrant;
use League\OAuth2\Server\Grant\RefreshTokenGrant;
use Flyokai\ApplicationCore\Application\Config as AppConfig;
use Flyokai\Application\Application\ConfigPath as AppConfigPath;
use Flyokai\OauthServer\ConfigPath as MyConfigPath;
use Flyokai\OauthServer\Exception\OAuthServerException as MyOAuthServerException;

class AuthorizationServerProvider
{
    protected array $servers = [];

    public function __construct(
        #[ServiceParameter] protected Repositories\ClientRepository $clientRepository,
        #[ServiceParameter] protected Repositories\AccessTokenRepository $accessTokenRepository,
        #[ServiceParameter] protected Repositories\ScopeRepository $scopeRepository,
        #[ServiceParameter] protected Repositories\UserRepository $userRepository,
        #[ServiceParameter] protected Repositories\RefreshTokenRepository $refreshTokenRepository,
        protected AppConfig $appConfig,
    )
    {
    }

    /**
     * @throws OAuthServerException
     */
    public function get(GrantType $grantType, GrantType ...$extraGrantTypes): AuthorizationServer
    {
        $storageId = $this->storageId($grantType, ...$extraGrantTypes);
        if (!isset($this->servers[$storageId])) {
            $this->servers[$storageId] = new AuthorizationServer(
                $this->clientRepository,
                $this->accessTokenRepository,
                $this->scopeRepository,
                $this->appConfig->get(MyConfigPath::PRIVATE_KEY),
                $this->appConfig->get(AppConfigPath::CRYPT_KEY),
            );
            //$this->servers[$storageId]->revokeRefreshTokens(false);
            $this->servers[$storageId]->enableGrantType(
                $this->createGrantType($grantType),
                $this->getAccessTokenTTL($grantType)
            );
            foreach ($extraGrantTypes as $__gt) {
                $this->servers[$storageId]->enableGrantType(
                    $this->createGrantType($__gt),
                    $this->getAccessTokenTTL($__gt)
                );
            }
        }
        return $this->servers[$storageId];
    }

    private function storageId(GrantType $grantType, GrantType ...$extraGrantTypes): string
    {
        $storageId[] = $grantType->value;
        foreach ($extraGrantTypes as $additionalGrant) {
            $storageId[] = $additionalGrant->value;
        }
        return implode('\0', $storageId);
    }

    /**
     * @throws OAuthServerException
     */
    private function createGrantType(GrantType $grantType): GrantTypeInterface
    {
        $grant = match ($grantType) {
            GrantType::CLIENT_CREDENTIALS => new ClientCredentialsGrant(),
            GrantType::REFRESH_TOKEN => new RefreshTokenGrant($this->refreshTokenRepository),
            GrantType::PASSWORD => new PasswordGrant($this->userRepository, $this->refreshTokenRepository),
        };
        if (in_array($grantType, [GrantType::REFRESH_TOKEN, GrantType::PASSWORD])) {
            $grant->setRefreshTokenTTL($this->getRefreshTokenTTL($grantType));
        }
        return $grant;
    }

    /**
     * @throws OAuthServerException
     */
    private function getRefreshTokenTTL(GrantType $grantType): DateInterval
    {
        return match ($grantType) {
            GrantType::REFRESH_TOKEN, GrantType::PASSWORD => new DateInterval('P1M'),
            default => throw MyOAuthServerException::runtimeError(
                sprintf('Refresh token TTL is not supported for "%s" grant type', $grantType->value)
            )
        };
    }

    private function getAccessTokenTTL(GrantType $grantType): DateInterval
    {
        return match ($grantType) {
            GrantType::REFRESH_TOKEN,
            GrantType::CLIENT_CREDENTIALS,
            GrantType::PASSWORD => new DateInterval('PT1H'),
        };
    }
}
