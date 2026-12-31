# flyokai/oauth-server

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

OAuth 2.0 server built on `league/oauth2-server` with AMPHP integration.

## Key Abstractions

### Grant Types
`GrantType` enum: CLIENT_CREDENTIALS, PASSWORD, REFRESH_TOKEN

### Providers
- `AuthorizationServerProvider` — factory creating League OAuth2 Server per grant type combination. TTLs: access=1h, refresh=1 month
- `ResourceServerProvider` — single ResourceServer for token validation

### League Repository Implementations
- `Repositories\UserRepository` — password grant: validates username + password via CryptHash
- `Repositories\ClientRepository` — validates client_id, secret, grant type
- `Repositories\AccessTokenRepository` — persist/revoke tokens (identifier + client_id + expires)
- `Repositories\RefreshTokenRepository` — persist/revoke refresh tokens
- `Repositories\ScopeRepository` — ACL-based scope finalization: returns (requested ∩ role-allowed) scopes

### Controllers
- `Controller\AccessToken` — POST /token endpoint, handles all grant types. Bridges Amp Request ↔ PSR-7 via PsrServerAdapter

### Authorization Guard
- `HandlerGuard\Authorization` — validates Bearer token via ResourceServer, extracts oauth_* attributes, checks scope against ProtectedHandler.resourceId()

### DTOs (Draft/Solid pairs)
- Client/ClientSolid, Token/TokenSolid, RefreshToken/RefreshTokenSolid

### Database Schema
- `flyok_oauth_client` (client_id, grant_type, key UNIQUE, secret UNIQUE, user_id FK, description)
- `flyok_oauth_token` (token_id, identifier UNIQUE, client_id FK, expires)
- `flyok_oauth_refresh_token` (refresh_token_id, identifier UNIQUE, client_id FK, expires)

### Auth Flows

**Password Grant**: POST /token (grant_type=password, username, password, client_id, client_secret) → validates client → validates user password → finalizes scopes (role ∩ requested) → returns access_token + refresh_token

**Client Credentials**: POST /token (grant_type=client_credentials, client_id, client_secret) → validates client → returns access_token (no refresh)

**Resource Protection**: Authorization: Bearer token → ResourceServer validates → extracts oauth_user_id, oauth_scopes → checks handler's resourceId() in scopes

## Gotchas

- **No user_id on token record**: inferred via client → user relationship
- **Scope finalization**: if no scopes requested, ALL role-allowed scopes granted
- **Client secret stored plain**: no hashing in DB
- **Refresh TTL hardcoded**: 1 month, not configurable
- **Single grant type per client**: client can only have one grant_type value
- **PSR-7 bridge**: Uses GuzzleHttp PSR-7 + PsrServerAdapter to bridge Amp HTTP
- **Bootstrap order**: After flyokai/application + flyokai/user
