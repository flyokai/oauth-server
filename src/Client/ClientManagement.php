<?php

namespace Flyokai\OauthServer\Client;

use CuyZ\Valinor\Mapper\MappingError;
use Flyokai\OauthServer\Dto\ClientSolid;

interface ClientManagement
{
    /**
     * @param array<string|int, mixed> $data
     *
     * @throws MappingError
     */
    public function createFromInput(array $data, string $userOrEmail, string $grantType): ClientSolid;
}
