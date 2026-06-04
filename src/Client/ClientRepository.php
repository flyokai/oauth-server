<?php

namespace Flyokai\OauthServer\Client;

use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\Dto\Client;
use Flyokai\OauthServer\Dto\ClientSolid;

interface ClientRepository
{
    /**
     * @param Client|ClientSolid|positive-int|non-empty-string|non-empty-string[] $entityId
     * @param mixed ...$tweaks
     * @return ClientSolid
     *
     * @throws EntityNotFoundException
     */
    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): ClientSolid;

    /**
     * @param Client|ClientSolid $user
     * @param mixed ...$tweaks
     * @return static
     */
    public function save(HasIdDto $user, mixed ...$tweaks): static;

    /**
     * @param Client|ClientSolid|positive-int|non-empty-string $user
     * @param mixed ...$tweaks
     * @return static
     *
     * @throws EntityNotFoundException
     */
    public function delete(HasIdDto|int|string $user, mixed ...$tweaks): static;
}
