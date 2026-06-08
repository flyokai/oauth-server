#!/usr/bin/env bash
#
# oauth-server example — exercise the password-grant flow end-to-end.
#
# Prerequisites:
#   - flyok-setup install completed
#   - HTTP server running:    php bin/flyok-console http:start
#   - A user with role:       php bin/flyok-console acl:role:create --name=admin '[]'
#                             php bin/flyok-console user:create --uname=alice --email=alice@example.com --pass='alice12345' --role=admin
#   - An OAuth client:        php bin/flyok-console oauth:client:create alice password
#                             (note: the printed client_id and client_secret)
#
# Then export env vars and run:
#   BASE_URL=http://localhost:8080 CLIENT_ID=… CLIENT_SECRET=… \
#       USERNAME=alice PASSWORD='alice12345' \
#       bash vendor/flyokai/oauth-server/examples/password_grant.sh

set -euo pipefail

: "${BASE_URL:=http://localhost:8080}"
: "${CLIENT_ID:?must set CLIENT_ID}"
: "${CLIENT_SECRET:?must set CLIENT_SECRET}"
: "${USERNAME:?must set USERNAME}"
: "${PASSWORD:?must set PASSWORD}"

echo "==> requesting password-grant token from $BASE_URL/token"
TOKEN_JSON=$(curl -sS -X POST "$BASE_URL/token" \
    -d grant_type=password \
    -d "client_id=$CLIENT_ID" \
    -d "client_secret=$CLIENT_SECRET" \
    -d "username=$USERNAME" \
    -d "password=$PASSWORD")
echo "$TOKEN_JSON" | jq .

ACCESS_TOKEN=$(echo "$TOKEN_JSON" | jq -r '.access_token')
REFRESH_TOKEN=$(echo "$TOKEN_JSON" | jq -r '.refresh_token')

echo
echo "==> using access token against /ping"
curl -sS -H "Authorization: Bearer $ACCESS_TOKEN" "$BASE_URL/ping" | jq .

echo
echo "==> rotating with refresh-token grant"
curl -sS -X POST "$BASE_URL/token" \
    -d grant_type=refresh_token \
    -d "client_id=$CLIENT_ID" \
    -d "client_secret=$CLIENT_SECRET" \
    -d "refresh_token=$REFRESH_TOKEN" | jq .
