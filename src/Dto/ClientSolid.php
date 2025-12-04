<?php

namespace Flyokai\OauthServer\Dto;

use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\DataMate\Solid;
use Flyokai\OauthServer\GrantType;

class ClientSolid implements HasIdDto, HasAltId, Solid
{
    use ClientTrait;
    use \Flyokai\DataMate\Helper\Solid;
    private string $fragileClassName = Client::class;
    public function __construct(
        public readonly GrantType $grant_type,
        public readonly string    $key,
        public readonly string    $secret,
        public readonly int       $client_id,
        public readonly int       $user_id,
        public readonly string    $created,
        public readonly string    $updated,
        public readonly string    $description = '',
    )
    {
    }
}
