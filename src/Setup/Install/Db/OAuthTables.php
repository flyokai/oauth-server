<?php

namespace Flyokai\OauthServer\Setup\Install\Db;

use Laminas\Db\Sql\ExpressionInterface;
use Flyokai\Application\Application\AbortException;
use Flyokai\Application\Setup\AbstractStep;
use Flyokai\Application\Setup\Context;
use Laminas\Db\Sql\Ddl;
use Laminas\Db\Sql\Ddl\Column;
use Laminas\Db\Sql\Ddl\Constraint;
use Laminas\Db\Sql\Ddl\Index\Index;
use Flyokai\User\Setup\TableName as UserTableName;
use Flyokai\OauthServer\Setup\TableName;
use Flyokai\Application\DB\Sql\Ddl\Column as MyColumn;

class OAuthTables extends AbstractStep
{
    /**
     * @throws AbortException
     */
    protected function _execute(Context $context): void
    {
        $clientTbl = (new Ddl\CreateTable(TableName::CLIENT->value))
            ->addColumn(new Column\Integer(
                'client_id',
                options: ['autoincrement'=>true, 'length'=>10, 'unsigned'=>true]
            ))
            ->addColumn(new Column\Varchar(
                'grant_type',
                length: 32,
                options: []
            ))
            ->addColumn(new Column\Varchar(
                'key',
                length: 32,
                options: []
            ))
            ->addColumn(new Column\Varchar(
                'secret',
                length: 64,
                options: []
            ))
            ->addColumn(new Column\Integer(
                'user_id',
                options: ['length'=>10, 'unsigned'=>true]
            ))
            ->addColumn(new Column\Varchar(
                'description',
                length: 255,
                options: []
            ))
            ->addColumn(new MyColumn\Timestamp(
                'created',
                default: 'CURRENT_TIMESTAMP()',
                options: ['default_type' => ExpressionInterface::TYPE_LITERAL]
            ))
            ->addColumn(new MyColumn\Timestamp(
                'updated',
                default: 'CURRENT_TIMESTAMP()',
                options: ['on_update' => true, 'default_type' => ExpressionInterface::TYPE_LITERAL]
            ))
            ->addConstraint(new Constraint\PrimaryKey('client_id'))
            ->addConstraint(new Constraint\UniqueKey(
                'key',
                'FLYOK_OAUTH_CLIENT__KEY'
            ))
            ->addConstraint(new Constraint\UniqueKey(
                'secret',
                'FLYOK_OAUTH_CLIENT__SECRET'
            ))
            ->addConstraint(new Index(
                'created',
                'FLYOK_OAUTH_CLIENT__CREATED'
            ))
            ->addConstraint(new Index(
                'updated',
                'FLYOK_OAUTH_CLIENT__UPDATED'
            ))
            ->addConstraint(new Constraint\ForeignKey(
                'FLYOK_OAUTH_CLIENT_USRID__FLYOK_USER_USRID',
                'user_id',
                UserTableName::USER->value,
                'user_id',
                'CASCADE',
                'CASCADE',
            ))
        ;

        $context->getDbHelper()->runCreateTable($clientTbl);

        $tokenTbl = (new Ddl\CreateTable(TableName::TOKEN->value))
            ->addColumn(new Column\Integer(
                'token_id',
                options: ['autoincrement'=>true, 'length'=>10, 'unsigned'=>true]
            ))
            ->addColumn(new Column\Varchar(
                'identifier',
                length: 128,
                options: []
            ))
            ->addColumn(new Column\Integer(
                'client_id',
                options: ['length'=>10, 'unsigned'=>true]
            ))
            ->addColumn(new MyColumn\Timestamp(
                'created',
                default: 'CURRENT_TIMESTAMP()',
                options: ['default_type' => ExpressionInterface::TYPE_LITERAL]
            ))
            ->addColumn(new MyColumn\Timestamp(
                'updated',
                default: 'CURRENT_TIMESTAMP()',
                options: ['on_update' => true, 'default_type' => ExpressionInterface::TYPE_LITERAL]
            ))
            ->addColumn(new Column\Timestamp(
                'expires',
                options: []
            ))
            ->addConstraint(new Constraint\PrimaryKey('token_id'))
            ->addConstraint(new Constraint\UniqueKey(
                'identifier',
                'FLYOK_OAUTH_TOKEN__IDENTIFIER'
            ))
            ->addConstraint(new Index(
                'created',
                'FLYOK_OAUTH_TOKEN__CREATED'
            ))
            ->addConstraint(new Index(
                'updated',
                'FLYOK_OAUTH_TOKEN__UPDATED'
            ))
            ->addConstraint(new Index(
                'expires',
                'FLYOK_OAUTH_TOKEN__EXPIRES'
            ))
            ->addConstraint(new Constraint\ForeignKey(
                'FLYOK_OAUTH_TOKEN_CLID__FLYOK_OAUTH_CLIENT_CLID',
                'client_id',
                TableName::CLIENT->value,
                'client_id',
                'CASCADE',
                'CASCADE',
            ))
        ;

        $context->getDbHelper()->runCreateTable($tokenTbl);

        $refreshTokenTbl = (new Ddl\CreateTable(TableName::REFRESH_TOKEN->value))
            ->addColumn(new Column\Integer(
                'refresh_token_id',
                options: ['autoincrement'=>true, 'length'=>10, 'unsigned'=>true]
            ))
            ->addColumn(new Column\Varchar(
                'identifier',
                length: 128,
                options: []
            ))
            ->addColumn(new Column\Integer(
                'client_id',
                options: ['length'=>10, 'unsigned'=>true]
            ))
            ->addColumn(new MyColumn\Timestamp(
                'created',
                default: 'CURRENT_TIMESTAMP()',
                options: ['default_type' => ExpressionInterface::TYPE_LITERAL]
            ))
            ->addColumn(new MyColumn\Timestamp(
                'updated',
                default: 'CURRENT_TIMESTAMP()',
                options: ['on_update' => true, 'default_type' => ExpressionInterface::TYPE_LITERAL]
            ))
            ->addColumn(new Column\Timestamp(
                'expires',
                options: []
            ))
            ->addConstraint(new Constraint\PrimaryKey('refresh_token_id'))
            ->addConstraint(new Constraint\UniqueKey(
                'identifier',
                'FLYOK_OAUTH_REFRESH_TOKEN__IDENTIFIER'
            ))
            ->addConstraint(new Index(
                'created',
                'FLYOK_OAUTH_REFRESH_TOKEN__CREATED'
            ))
            ->addConstraint(new Index(
                'updated',
                'FLYOK_OAUTH_REFRESH_TOKEN__UPDATED'
            ))
            ->addConstraint(new Index(
                'expires',
                'FLYOK_OAUTH_REFRESH_TOKEN__EXPIRES'
            ))
            ->addConstraint(new Constraint\ForeignKey(
                'FLYOK_OAUTH_REFRESH_TOKEN_CLID__FLYOK_OAUTH_CLIENT_CLID',
                'client_id',
                TableName::CLIENT->value,
                'client_id',
                'CASCADE',
                'CASCADE',
            ))
        ;

        $context->getDbHelper()->runCreateTable($refreshTokenTbl);
    }
}
