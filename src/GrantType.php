<?php

namespace Flyokai\OauthServer;

enum GrantType: string
{
    use \Flyokai\DataMate\Helper\StringEnumTrait;

    case CLIENT_CREDENTIALS = 'client_credentials';
    case PASSWORD = 'password';
    case REFRESH_TOKEN = 'refresh_token';
}
