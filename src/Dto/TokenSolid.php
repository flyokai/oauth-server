<?php

namespace Flyokai\OauthServer\Dto;

use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\DataMate\Solid;

class TokenSolid implements HasIdDto, HasAltId, Solid
{
    use TokenTrait;
    use \Flyokai\DataMate\Helper\Solid;
    private string $fragileClassName = Token::class;
    public function __construct(
        public readonly string $identifier,
        public readonly int    $token_id,
        public readonly int    $client_id,
        public readonly string $created,
        public readonly string $updated,
        public readonly string $expires,
    )
    {
    }
}
