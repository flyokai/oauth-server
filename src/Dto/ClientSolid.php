<?php

namespace Flyokai\OauthServer\Dto;

use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\DataMate\Solid;
use Flyokai\DbSchema\Attribute\Column;
use Flyokai\DbSchema\Attribute\ForeignKey;
use Flyokai\DbSchema\Attribute\Index;
use Flyokai\DbSchema\Attribute\PrimaryKey;
use Flyokai\DbSchema\Attribute\Table;
use Flyokai\DbSchema\Attribute\UniqueKey;
use Flyokai\OauthServer\GrantType;
use Flyokai\User\Dto\UserSolid;

#[Table(name: 'flyok_oauth_client')]
#[UniqueKey(name: 'FLYOK_OAUTH_CLIENT__KEY', columns: ['key'])]
#[UniqueKey(name: 'FLYOK_OAUTH_CLIENT__SECRET', columns: ['secret'])]
#[Index(name: 'FLYOK_OAUTH_CLIENT__CREATED', columns: ['created'])]
#[Index(name: 'FLYOK_OAUTH_CLIENT__UPDATED', columns: ['updated'])]
#[ForeignKey(
    name: 'FLYOK_OAUTH_CLIENT_USRID__FLYOK_USER_USRID',
    columns: ['user_id'],
    referencesDto: UserSolid::class,
    referencesColumns: ['user_id'],
    onDelete: ForeignKey::CASCADE,
    onUpdate: ForeignKey::CASCADE,
)]
class ClientSolid implements HasIdDto, HasAltId, Solid
{
    use ClientTrait;
    use \Flyokai\DataMate\Helper\Solid;
    private string $draftClassName = Client::class;
    public function __construct(
        #[Column(length: 32)]
        public readonly GrantType $grant_type,
        #[Column(length: 32)]
        public readonly string    $key,
        #[Column(length: 64)]
        public readonly string    $secret,
        #[PrimaryKey(autoIncrement: true)]
        public readonly int       $client_id,
        #[Column(unsigned: true)]
        public readonly int       $user_id,
        #[Column(type: 'timestamp', defaultExpression: 'CURRENT_TIMESTAMP')]
        public readonly string    $created,
        #[Column(type: 'timestamp', defaultExpression: 'CURRENT_TIMESTAMP', onUpdateExpression: 'CURRENT_TIMESTAMP')]
        public readonly string    $updated,
        #[Column(length: 255)]
        public readonly string    $description = '',
    )
    {
    }
}
