<?php

namespace Flyokai\OauthServer\Dto;

use Flyokai\DataMate\Fragile;
use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;

class Token implements HasIdDto, HasAltId, Fragile
{
    use TokenTrait;
    use \Flyokai\DataMate\Helper\Fragile;
    private string $solidClassName = TokenSolid::class;
    public function __construct(
        public readonly string  $identifier,
        public readonly ?int    $token_id = null,
        public readonly ?int    $client_id = null,
        public readonly ?string $client_key = null,
        public readonly ?string $created = null,
        public readonly ?string $updated = null,
        public readonly ?string $expires = null,
    )
    {
    }
}
