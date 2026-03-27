<?php

namespace Flyokai\OauthServer\Setup;

enum TableName: string
{
    case CLIENT = 'flyok_oauth_client';
    case TOKEN = 'flyok_oauth_token';
    case REFRESH_TOKEN = 'flyok_oauth_refresh_token';
}
