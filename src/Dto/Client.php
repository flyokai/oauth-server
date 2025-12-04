<?php

namespace Flyokai\OauthServer\Dto;

use Flyokai\DataMate\Fragile;
use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\OauthServer\GrantType;

class Client implements HasIdDto, HasAltId, Fragile
{
    use ClientTrait;
    use \Flyokai\DataMate\Helper\Fragile;
    private string $solidClassName = ClientSolid::class;
    public function __construct(
        public readonly GrantType $grant_type,
        public readonly string    $key,
        public readonly string    $secret,
        public readonly ?int      $client_id = null,
        public readonly ?int      $user_id = null,
        public readonly ?string   $username = null,
        public readonly ?string   $email = null,
        public readonly ?string   $created = null,
        public readonly ?string   $updated = null,
        public readonly string   $description = '',
    )
    {
    }
}
