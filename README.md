# flyokai/oauth-server

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

> OAuth 2.0 server for Flyokai — built on `league/oauth2-server`, integrated with the AMPHP HTTP server, and ACL-aware.

Issues and validates access/refresh tokens; gates HTTP routes via a `HandlerGuard\Authorization`. Supports `password`, `client_credentials`, and `refresh_token` grants out of the box.

## Features

- **Three grants** — `PASSWORD`, `CLIENT_CREDENTIALS`, `REFRESH_TOKEN`
- **POST `/token`** endpoint via `Controller\AccessToken`
- **`HandlerGuard\Authorization`** — Bearer token validation + scope check against `ProtectedHandler::resourceId()`
- **PSR-7 ↔ AMPHP bridge** — uses `Flyokai\Misc\PsrServerAdapter`
- **ACL-based scope finalisation** — granted scope = (requested ∩ role-allowed)
- **Database tables** — `flyok_oauth_client`, `flyok_oauth_token`, `flyok_oauth_refresh_token`
- **Draft/Solid DTOs** — `Client` ↔ `ClientSolid`, `Token` ↔ `TokenSolid`, `RefreshToken` ↔ `RefreshTokenSolid`

## Installation

```bash
composer require flyokai/oauth-server
```

## Quick start

### Get a token (password grant)

```bash
curl -X POST http://localhost:8080/flyok-app/oauth/access_token \
  -d grant_type=password \
  -d username=alice \
  -d password='secret-passphrase' \
  -d client_id=my-client \
  -d client_secret=client-secret \
  -d scope=read,write
```

Response:

```json
{
  "token_type":    "Bearer",
  "expires_in":    3600,
  "access_token":  "…",
  "refresh_token": "…"
}
```

### Get a token (client_credentials)

```bash
curl -X POST http://localhost:8080/flyok-app/oauth/access_token \
  -d grant_type=client_credentials \
  -d client_id=my-client \
  -d client_secret=client-secret
```

(no refresh token issued)

### Use the token

```bash
curl -H 'Authorization: Bearer …' http://localhost:8080/resource
```

A handler protected by `HandlerGuard\Authorization` will:

1. Validate the Bearer token via the League ResourceServer
2. Extract `oauth_user_id`, `oauth_scopes`, etc. into request attributes
3. Check that the handler's `resourceId()` is in the granted scopes

## Components

| Class | Role |
|-------|------|
| `Provider\AuthorizationServerProvider` | Factory for League OAuth2 Server, per grant-type combination. TTLs: access = 1h, refresh = 1 month |
| `Provider\ResourceServerProvider` | Single ResourceServer for token validation |
| `Repositories\UserRepository` | Password grant: validates username + password via `CryptHash` |
| `Repositories\ClientRepository` | Validates `client_id`, `client_secret`, grant type |
| `Repositories\AccessTokenRepository` | Persist/revoke tokens |
| `Repositories\RefreshTokenRepository` | Persist/revoke refresh tokens |
| `Repositories\ScopeRepository` | ACL-based scope finalisation (requested ∩ role-allowed) |
| `Controller\AccessToken` | POST `/token` for all grants |
| `HandlerGuard\Authorization` | Bearer-token guard for protected handlers |

## Database schema

| Table | Columns |
|-------|---------|
| `flyok_oauth_client` | `client_id`, `grant_type`, `key` UNIQUE, `secret` UNIQUE, `user_id` FK, `description` |
| `flyok_oauth_token` | `token_id`, `identifier` UNIQUE, `client_id` FK, `expires` |
| `flyok_oauth_refresh_token` | `refresh_token_id`, `identifier` UNIQUE, `client_id` FK, `expires` |

## Auth flows

### Password grant

`POST /token` with `grant_type=password`, `username`, `password`, `client_id`, `client_secret`:

1. Validate the client
2. Validate the user password
3. Finalise scopes (role ∩ requested)
4. Return `access_token` + `refresh_token`

### Client credentials

`POST /token` with `grant_type=client_credentials`, `client_id`, `client_secret`:

1. Validate the client
2. Return `access_token` (no refresh)

### Resource protection

```php
final class MyHandler implements ProtectedHandler
{
    public function resourceId(): string { return 'my-resource'; }
    public function handleRequest(Request $request): Response { /* … */ }
}
```

`HandlerGuard\Authorization` validates the `Authorization: Bearer …` header, populates request attributes (`oauth_user_id`, `oauth_scopes`, …), and rejects when `resourceId()` is not in the granted scopes.

## Gotchas

- **No `user_id` on the token record** — inferred via `client → user`.
- **Empty requested scope** — granted = all role-allowed scopes.
- **Client secret stored in plaintext** — no hashing in DB.
- **Refresh TTL is hardcoded** — 1 month, not configurable.
- **Single grant type per client** — `flyok_oauth_client.grant_type` is a single value.
- **PSR-7 bridge** — uses `GuzzleHttp\Psr7` + `PsrServerAdapter`.
- **Bootstrap order** — must load after `flyokai/application` and `flyokai/user`.

## See also

- [`flyokai/user`](https://github.com/flyokai/user) — provides the `User` repository
- [`flyokai/application`](https://github.com/flyokai/application) — ACL, HandlerGuard infrastructure
- [`flyokai/misc`](https://github.com/flyokai/misc) — `CryptKey`, `PsrServerAdapter`

## License

MIT
