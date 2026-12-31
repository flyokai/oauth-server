<?php

namespace Flyokai\OauthServer\Token;

use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\Token;
use Flyokai\OauthServer\Dto\TokenSolid;

interface TokenRepository
{
    /**
     * @param Token|TokenSolid|positive-int|non-empty-string|non-empty-string[] $entityId
     * @param mixed ...$tweaks
     * @return TokenSolid
     *
     * @throws EntityNotFoundException
     */
    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): TokenSolid;

    /**
     * @param Token|TokenSolid $user
     * @param mixed ...$tweaks
     * @return static
     */
    public function save(HasIdDto $user, mixed ...$tweaks): static;

    /**
     * @param Token|TokenSolid|positive-int|non-empty-string $user
     * @param mixed ...$tweaks
     * @return static
     *
     * @throws EntityNotFoundException
     */
    public function delete(HasIdDto|int|string $user, mixed ...$tweaks): static;
}
