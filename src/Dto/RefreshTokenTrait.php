<?php

namespace Flyokai\OauthServer\Dto;

trait RefreshTokenTrait
{
    use \Flyokai\DataMate\Helper\DtoTrait {
        toDbRow as protected traitToDbRow;
    }
    use \Flyokai\DataMate\Helper\HasId;
    use \Flyokai\DataMate\Helper\HasAltId;

    public function toDbRow(): array
    {
        $dbRow = $this->traitToDbRow();
        unset($dbRow['client_key']);
        return $dbRow;
    }

    private static string $type = 'oauth:refresh_token';
    private static string $idKey = 'refresh_token_id';

    protected static ?array $altIdKeys=null;
    public static function altIdKeys(): array
    {
        return self::$altIdKeys ??= self::prepareAltIdKeys(['identifier']);
    }
}
