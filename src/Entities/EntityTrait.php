<?php

namespace Flyokai\OauthServer\Entities;

use Flyokai\OauthServer\Exception\OAuthServerException;

trait EntityTrait
{
    /**
     * @var non-empty-string|null
     */
    protected ?string $identifier=null;

    /**
     * @return non-empty-string
     */
    public function getIdentifier(): string
    {
        if (null === $this->identifier) {
            throw OAuthServerException::runtimeError(sprintf(
                '"%s::%s" is undefined',
                static::class, 'identifier'
            ));
        }
        return $this->identifier;
    }

    /**
     * @param non-empty-string $identifier
     */
    public function setIdentifier(string $identifier): void
    {
        $this->identifier = $identifier;
    }
}
