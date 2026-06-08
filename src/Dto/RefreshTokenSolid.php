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

#[Table(name: 'flyok_oauth_refresh_token')]
#[UniqueKey(name: 'FLYOK_OAUTH_REFRESH_TOKEN__IDENTIFIER', columns: ['identifier'])]
#[Index(name: 'FLYOK_OAUTH_REFRESH_TOKEN__CREATED', columns: ['created'])]
#[Index(name: 'FLYOK_OAUTH_REFRESH_TOKEN__UPDATED', columns: ['updated'])]
#[Index(name: 'FLYOK_OAUTH_REFRESH_TOKEN__EXPIRES', columns: ['expires'])]
#[ForeignKey(
    name: 'FLYOK_OAUTH_REFRESH_TOKEN_CLID__FLYOK_OAUTH_CLIENT_CLID',
    columns: ['client_id'],
    referencesDto: ClientSolid::class,
    referencesColumns: ['client_id'],
    onDelete: ForeignKey::CASCADE,
    onUpdate: ForeignKey::CASCADE,
)]
class RefreshTokenSolid implements HasIdDto, HasAltId, Solid
{
    use RefreshTokenTrait;
    use \Flyokai\DataMate\Helper\Solid;
    private string $draftClassName = RefreshToken::class;
    public function __construct(
        #[Column(length: 128)]
        public readonly string $identifier,
        #[PrimaryKey(autoIncrement: true)]
        public readonly int    $refresh_token_id,
        #[Column(unsigned: true)]
        public readonly int    $client_id,
        #[Column(type: 'timestamp', defaultExpression: 'CURRENT_TIMESTAMP')]
        public readonly string $created,
        #[Column(type: 'timestamp', defaultExpression: 'CURRENT_TIMESTAMP', onUpdateExpression: 'CURRENT_TIMESTAMP')]
        public readonly string $updated,
        #[Column(type: 'timestamp')]
        public readonly string $expires,
    )
    {
    }
}
