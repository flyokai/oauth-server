# flyokai/oauth-server

OAuth 2.0 server (league/oauth2-server) with AMPHP integration, supporting password, client_credentials, and refresh_token grants.

See [AGENTS.md](AGENTS.md) for detailed module knowledge.

## Quick Reference

- **Grants**: CLIENT_CREDENTIALS, PASSWORD, REFRESH_TOKEN
- **Endpoint**: POST /token via `Controller\AccessToken`
- **Guard**: `HandlerGuard\Authorization` validates Bearer tokens
- **Tables**: flyok_oauth_client, flyok_oauth_token, flyok_oauth_refresh_token
- **TTLs**: access=1h, refresh=1 month (hardcoded)
- **Scopes**: ACL-based, filtered by user role permissions
