<?php

namespace Flyokai\OauthServer\Dto;

use Flyokai\DataMate\Fragile;
use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;

class RefreshToken implements HasIdDto, HasAltId, Fragile
{
    use RefreshTokenTrait;
    use \Flyokai\DataMate\Helper\Fragile;
    private string $solidClassName = RefreshTokenSolid::class;
    public function __construct(
        public readonly string  $identifier,
        public readonly ?int    $refresh_token_id = null,
        public readonly ?int    $client_id = null,
        public readonly ?string $client_key = null,
        public readonly ?string $created = null,
        public readonly ?string $updated = null,
        public readonly ?string $expires = null,
    )
    {
    }
}
