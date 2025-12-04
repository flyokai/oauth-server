<?php

namespace Flyokai\OauthServer\Setup;

enum TableName: string
{
    case CLIENT = 'ftsu_oauth_client';
    case TOKEN = 'ftsu_oauth_token';
    case REFRESH_TOKEN = 'ftsu_oauth_refresh_token';
}
