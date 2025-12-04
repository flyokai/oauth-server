<?php

namespace Flyokai\OauthServer\Entities;

use League\OAuth2\Server\Entities\AccessTokenEntityInterface;
use League\OAuth2\Server\Entities\Traits\AccessTokenTrait;
use Flyokai\OauthServer\Dto\TokenSolid;
use Flyokai\OauthServer\Exception\OAuthServerException;

class AccessTokenEntity implements AccessTokenEntityInterface
{
    use AccessTokenTrait;
    use TokenEntityTrait;
    use EntityTrait;

    const TYPE = 'ScopeEntity';

    protected ?TokenSolid $tokenDto = null;

    public function setTokenDto(?TokenSolid $tokenDto): AccessTokenEntity
    {
        $this->tokenDto = $tokenDto;
        return $this;
    }

    /**
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function getTokenDto(): TokenSolid
    {
        if (null === $this->tokenDto) {
            throw OAuthServerException::runtimeError(sprintf(
                '"%s::%s" is undefined',
                static::class, 'tokenDto'
            ));
        }
        return $this->tokenDto;
    }
}
