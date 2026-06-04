<?php

namespace Flyokai\OauthServer\RefreshToken;

use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\RefreshToken;
use Flyokai\OauthServer\Dto\RefreshTokenSolid;

interface RefreshTokenRepository
{
    /**
     * @param RefreshToken|RefreshTokenSolid|positive-int|non-empty-string|non-empty-string[] $entityId
     * @param mixed ...$tweaks
     * @return RefreshTokenSolid
     *
     * @throws EntityNotFoundException
     */
    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): RefreshTokenSolid;

    /**
     * @param RefreshToken|RefreshTokenSolid $user
     * @param mixed ...$tweaks
     * @return static
     */
    public function save(HasIdDto $user, mixed ...$tweaks): static;

    /**
     * @param RefreshToken|RefreshTokenSolid|positive-int|non-empty-string $user
     * @param mixed ...$tweaks
     * @return static
     *
     * @throws EntityNotFoundException
     */
    public function delete(HasIdDto|int|string $user, mixed ...$tweaks): static;
}
