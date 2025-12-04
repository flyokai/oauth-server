<?php

namespace Flyokai\OauthServer\Dto;

use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\DataMate\Solid;

class RefreshTokenSolid implements HasIdDto, HasAltId, Solid
{
    use RefreshTokenTrait;
    use \Flyokai\DataMate\Helper\Solid;
    private string $fragileClassName = RefreshToken::class;
    public function __construct(
        public readonly string $identifier,
        public readonly int    $refresh_token_id,
        public readonly int    $client_id,
        public readonly string $created,
        public readonly string $updated,
        public readonly string $expires,
    )
    {
    }
}
