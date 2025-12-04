<?php

namespace Flyokai\OauthServer\Dto;

use Random\RandomException;

trait ClientTrait
{
    use \Flyokai\DataMate\Helper\DtoTrait {
        toDbRow as protected traitToDbRow;
    }
    use \Flyokai\DataMate\Helper\HasId;
    use \Flyokai\DataMate\Helper\HasAltId;

    public function toDbRow(): array
    {
        $dbRow = $this->traitToDbRow();
        unset($dbRow['username']);
        unset($dbRow['email']);
        return $dbRow;
    }

    /**
     * @throws RandomException
     */
    public static function generateUniqueIdentifier(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    public const KEY_LENGTH = 16;
    public const SECRET_LENGTH = 32;

    private static string $type = 'oauth:client';
    private static string $idKey = 'client_id';

    protected static ?array $altIdKeys=null;
    public static function altIdKeys(): array
    {
        return self::$altIdKeys ??= self::prepareAltIdKeys(['key']);
    }
}
