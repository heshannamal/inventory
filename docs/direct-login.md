# Trusted website direct login

POST /api/v1/auth/direct-login (HTTPS, JSON only).

This route reuses the existing inventory_products_api System API credentials, including the API token as the HMAC key. No new System API key, API token or signing secret is required. Only trusted backends should have access to the API token. Baddies is configured as the first provider. Anyone holding that token can sign a direct-login request, so keep it strictly server-side and rotate it if exposed.

## Configure Inventory

1. Run the new migrations: php artisan migrate --force.
2. Keep the existing active inventory_products_api key and its API token in System Configurations > System API. No new record is needed.
3. Set BADDIES_DIRECT_LOGIN_INVENTORY_ID=1 in Inventory .env if needed (1 is the default). Keep ENCORE_API_KEY=inventory_products_api and ENCORE_API_TOKEN on the Baddies backend. The API token must be at least 32 characters. The old BADDIES_DIRECT_LOGIN_API_KEY, BADDIES_DIRECT_LOGIN_SIGNING_SECRET and ENCORE_DIRECT_LOGIN_SIGNING_SECRET variables are no longer used.
4. Run php artisan optimize:clear. Other trusted providers require a separate entry in config/direct_login.php. Rotate the existing System API token through Inventory and update the caller if the token has been exposed; old tokens and signatures will no longer authenticate. The product API token is now also a trusted authentication credential.

## Trusted caller

Only call after the training backend has authenticated an active customer AND verified ownership of their email. In particular do not treat a first-time password setup based just on an email address or an unverified social profile as verified. Never accept the verification flag or customer identifier from the browser.

Example Laravel backend request (the fields are derived from the authenticated training customer). Read the URL, API key, API token and timeout through the Baddies service configuration; ENCORE_API_URL already includes /api (e.g. http://localhost/inventory/api for local development).

~~~php
$payload = [
    'provider' => 'baddies',
    'external_customer_id' => (string) $customer->id,
    'first_name' => $customer->first_name,
    'last_name' => $customer->last_name,
    'email' => $customer->email,
    'phone' => $customer->phone,
    'email_verified' => true, // only after genuine verification
    'password_hash' => $customer->password, // optional; never plaintext
];

$body = json_encode($payload, JSON_THROW_ON_ERROR);
$timestamp = (string) time();
$nonce = bin2hex(random_bytes(24));
$signature = hash_hmac('sha256', $timestamp."\n".$nonce."\n".$body, $apiToken);

$response = Http::acceptJson()
    ->timeout($apiTimeout) // ENCORE_API_TIMEOUT, e.g. 30
    ->withHeaders([
        'API-Key' => $apiKey,
        'API-Token' => $apiToken,
        'X-Direct-Login-Timestamp' => $timestamp,
        'X-Direct-Login-Nonce' => $nonce,
        'X-Direct-Login-Signature' => $signature,
    ])
    ->withBody($body, 'application/json')
    ->post(rtrim($inventoryApiUrl, '/').'/v1/auth/direct-login');
~~~

Sign the exact JSON bytes sent, with the Unix timestamp, newline, fresh random nonce and newline before the JSON, using lowercase hex HMAC-SHA256 with the existing API token as its key. Clock tolerance is 120 seconds. Every attempt needs a fresh nonce and signature, including retries. Keep system clocks synchronized.

## Account behavior

- Stable provider + external customer ID is the primary identity. The incoming verified email must match the linked account.
- First-time matching uses normalized email. Only active customer-only accounts can link. Inactive, deleted, staff, conflicting identities and directly granted permissions are rejected.
- If an existing local account has no verified email, the owner must prove the existing shop password once. The caller may submit an explicitly entered existing_account_password in the signed body for that single attempt. It is only checked against the existing Inventory hash and is never stored. Do not automatically send the training password or log payloads. If unable to prove ownership, stop and arrange supported account verification; do not create a duplicate.
- New Baddies customers get inventory type 1 by default, configured on Inventory (not controlled by a request header), customer role and detail record. Existing customer inventory assignments remain unchanged. ENCORE_SALES_CHANNEL_ID=1 and ENCORE_INVENTORY_TYPE_ID=1 are used as usual for applicable product/shop API calls; sales channel is not assigned by direct login. A PHP bcrypt hash ($2y$, cost 10–14) is copied only when the configured hashing driver is bcrypt and import is enabled for that provider. Missing hashes get a random unusable local password; no reversible temp password is created. Existing account passwords and profile details stay unchanged.
- New tokens expire after eight hours (or sooner if the global Sanctum expiration is shorter). Save data.token in the backend shop session, never in URLs. Use the existing Authorization: Bearer header on customer APIs with their existing API key/token as required. Re-authenticate with a fresh signed request if expired; call POST /api/v1/auth/logout to revoke the current token on logout.
- A direct-login token is rejected by api.user.auth if the user later ceases to be an active customer-only account.

Success contains success, message, and data.token_type, data.token, data.expires_at, data.is_new_customer, data.provider, data.external_customer_id, data.user, data.roles and data.permissions.

Errors have success:false, message, error_code and invalid_fields. Key errors come from ApiTokenAuth. Other codes include INVALID_SIGNATURE (401), EMAIL_VERIFICATION_REQUIRED (403), PROVIDER_NOT_AUTHORIZED (403), ACCOUNT_UNAVAILABLE (403), REPLAYED_REQUEST (409), ACCOUNT_LINK_VERIFICATION_REQUIRED (409), IDENTITY_CONFLICT (409), UNSUPPORTED_PASSWORD_HASH (422), DIRECT_LOGIN_UNAVAILABLE (503). Do not fall back to the public social-login endpoint.

Baddies-side integration is deliberately separate from this Inventory change. Ensure real ownership verification in Baddies before enabling the integration. Disable any request body/credential logging or tracing at the calling server and reverse proxies.
