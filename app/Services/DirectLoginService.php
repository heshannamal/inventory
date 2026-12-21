<?php

namespace App\Services;

use App\Models\CustomerDetail;
use App\Models\InventoryType;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DirectLoginService
{
    private const DEFAULT_INVENTORY_ID = 1;
    private const TOKEN_MINUTES = 480;
    private const CLOCK_SKEW_SECONDS = 120;

    public function login(Request $request): JsonResponse
    {
        try {
            if (!$request->isJson()) {
                $this->reject(415, 'JSON_REQUIRED', 'A JSON request body is required.');
            }

            // Only the JSON body is signed; never read identity data from query parameters.
            $payload = json_decode($request->getContent(), true);
            if (!is_array($payload)) {
                $this->reject(422, 'INVALID_REQUEST', 'Invalid JSON request body.');
            }
            $validator = Validator::make($payload, [
                'provider' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9_-]+$/D'],
                'external_customer_id' => ['nullable', 'string', 'max:128', 'regex:/^[A-Za-z0-9_-]+$/D'],
                'first_name' => 'required|string|max:100',
                'last_name' => 'nullable|string|max:100',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:50',
                'email_verified' => 'required|boolean',
                'inventory_id' => 'nullable|integer|min:1',
                'password_hash' => 'nullable|string|max:255',
                'existing_account_password' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                $this->reject(422, 'INVALID_REQUEST', 'Invalid customer details.', $validator->errors()->keys());
            }

            $data = $validator->validated();
            $record = $request->attributes->get('api_record');

            // The existing product API credential authorizes trusted storefront backends.
            // The provider is an attribution label, not a separate credential or configuration.
            if (!$record
                || !hash_equals('inventory_products_api', (string) $record->api_key)
                || strlen((string) ($record->api_token ?? '')) < 32) {
                $this->reject(403, 'PROVIDER_NOT_AUTHORIZED', 'Direct login requires the inventory product API credentials.');
            }

            // ApiTokenAuth has already authenticated this active System API record.
            // Use that same token for the HMAC; no extra secret is configured.
            $this->verifySignature($request, $data['provider'], (string) $record->api_token);

            // The trusted backend must assert actual proof of email ownership.
            if ($data['email_verified'] !== true) {
                $this->reject(403, 'EMAIL_VERIFICATION_REQUIRED', 'Verify the customer email before direct login.');
            }

            $data['email'] = Str::lower(trim($data['email']));
            $connection = DB::connection((new User)->getConnectionName());
            $response = $connection->transaction(function () use ($data) {
                // Match only by verified, normalized email, including soft-deleted
                // users so an unavailable account is never silently recreated.
                $matches = User::withTrashed()->whereRaw('LOWER(email) = ?', [$data['email']])
                    ->lockForUpdate()->get();

                if ($matches->count() > 1) {
                    $this->reject(409, 'IDENTITY_CONFLICT', 'The customer account needs review.');
                }

                $user = $matches->first();
                $new = !$user;
                if ($user) {
                    $this->requireCustomer($user);
                    // Email from the trusted provider is verified. For a pre-existing
                    // local account with unverified email, also prove its password
                    // once before recording the email as verified.
                    if (!$user->email_verified_at) {
                        if (!$this->hasExistingAccountProof($data, $user)) {
                            $this->reject(409, 'ACCOUNT_LINK_VERIFICATION_REQUIRED', 'Verify ownership of the existing shop account before direct login.');
                        }
                        $user->email_verified_at = now();
                        $user->save();
                    }
                } else {
                    $user = $this->createCustomer($data);
                }

                $detail = CustomerDetail::withTrashed()->where('user_id', $user->id)->lockForUpdate()->first();
                if ($detail && ($detail->trashed() || (isset($detail->is_active) && (int) $detail->is_active !== 1))) {
                    $this->reject(403, 'ACCOUNT_UNAVAILABLE', 'The customer account is unavailable.');
                }
                if (!$detail) {
                    $detail = CustomerDetail::create([
                        'user_id' => $user->id,
                        'first_name' => $data['first_name'],
                        'last_name' => $data['last_name'] ?? '',
                        'phone_number' => $data['phone'] ?? null,
                        'is_active' => 1,
                    ]);
                }

                $minutes = self::TOKEN_MINUTES;
                if ((int) config('sanctum.expiration') > 0) {
                    $minutes = min($minutes, (int) config('sanctum.expiration'));
                }
                $expires = now()->addMinutes($minutes);
                $token = $user->createToken('direct-login:'.$data['provider'], ['customer-shop'], $expires);

                return [
                    'token_type' => 'Bearer',
                    'token' => $token->plainTextToken,
                    'expires_at' => $expires->toISOString(),
                    'is_new_customer' => $new,
                    'provider' => $data['provider'],
                    'external_customer_id' => $data['external_customer_id'] ?? null,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'first_name' => $detail->first_name,
                        'last_name' => $detail->last_name,
                        'email' => $user->email,
                        'user_group_id' => $user->user_group_id,
                        'user_group_ids' => $user->getUserGroupIds(),
                        'user_groups' => $user->userGroups()->select('user_groups.id', 'user_groups.name')->get()
                            ->map(fn ($group) => ['id' => $group->id, 'name' => $group->name])->values()->all(),
                        'inventory_id' => $user->inventory_id,
                        'inventory_type_ids' => $user->getInventoryTypeIds(),
                        'inventory_types' => $user->inventoryTypes()->select('inventory_types.id', 'inventory_types.name')->get()
                            ->map(fn ($type) => ['id' => $type->id, 'name' => $type->name])->values()->all(),
                        'profile_pic_url' => $user->profile_pic_url,
                    ],
                    'roles' => ['customer'],
                    'permissions' => $user->getAllPermissions()->pluck('name')->values()->all(),
                ];
            }, 3);

            return response()->json([
                'success' => true,
                'message' => 'Customer authenticated successfully.',
                'data' => $response,
            ])->header('Cache-Control', 'no-store');
        } catch (HttpResponseException $exception) {
            return $exception->getResponse();
        } catch (QueryException $exception) {
            // Do not report SQL bindings or request contents (they may contain credentials).
            if (in_array((string) $exception->getCode(), ['23000', '23505'], true)) {
                return $this->error(409, 'IDENTITY_CONFLICT', 'The customer account needs review. Retry with a fresh signed request.');
            }
            Log::error('Direct login database operation failed.', ['exception_type' => get_class($exception)]);
            return $this->error(503, 'DIRECT_LOGIN_UNAVAILABLE', 'Direct login is temporarily unavailable.');
        } catch (\Throwable $exception) {
            Log::error('Direct login failed.', ['exception_type' => get_class($exception)]);
            return $this->error(503, 'DIRECT_LOGIN_UNAVAILABLE', 'Direct login is temporarily unavailable.');
        }
    }

    private function verifySignature(Request $request, string $provider, string $secret): void
    {
        $timestamp = (string) $request->header('X-Direct-Login-Timestamp', '');
        $nonce = (string) $request->header('X-Direct-Login-Nonce', '');
        $signature = (string) $request->header('X-Direct-Login-Signature', '');
        $skew = self::CLOCK_SKEW_SECONDS;

        if (!preg_match('/^[0-9]{10}$/D', $timestamp)
            || abs(now()->timestamp - (int) $timestamp) > $skew
            || !preg_match('/^[A-Za-z0-9_-]{16,80}$/D', $nonce)
            || !preg_match('/^[a-f0-9]{64}$/D', $signature)) {
            $this->reject(401, 'INVALID_SIGNATURE', 'Invalid or expired signed request.');
        }

        $expected = hash_hmac('sha256', $timestamp."\n".$nonce."\n".$request->getContent(), $secret);
        if (!hash_equals($expected, $signature)) {
            $this->reject(401, 'INVALID_SIGNATURE', 'Invalid or expired signed request.');
        }

        // Reuse the application's persistent cache. Cache::add is atomic,
        // so simultaneous requests cannot claim the same nonce.
        $store = (string) config('cache.default');
        $driver = config('cache.stores.'.$store.'.driver');
        if (!in_array($driver, ['database', 'file', 'redis', 'memcached', 'dynamodb'], true)) {
            $this->reject(503, 'DIRECT_LOGIN_UNAVAILABLE', 'A persistent cache store is required for direct login.');
        }

        $key = 'direct-login:nonce:'.hash('sha256', $provider.'|'.$nonce);
        // Five minutes exceeds the full permitted two-sided timestamp window.
        if (!Cache::store($store)->add($key, true, now()->addMinutes(5))) {
            $this->reject(409, 'REPLAYED_REQUEST', 'Request already used. Generate a new signed request.');
        }
    }

    private function requireCustomer(?User $user): void
    {
        if (!$user || $user->trashed() || (int) $user->is_active !== 1
            || (int) $user->is_customer !== 1 || !$user->isCustomerOnly()
            || $user->getDirectPermissions()->isNotEmpty()) {
            $this->reject(403, 'ACCOUNT_UNAVAILABLE', 'The customer account is unavailable.');
        }
    }

    private function hasExistingAccountProof(array $data, User $user): bool
    {
        // A general API token is not proof of the local password. Only use an
        // explicitly provided existing shop password, transiently, if linking
        // a local account without verified email.
        $password = $data['existing_account_password'] ?? null;
        if (!is_string($password) || $password === '' || !$user->password) return false;
        try {
            return Hash::check($password, $user->password);
        } catch (\RuntimeException) {
            return false;
        }
    }

    private function createCustomer(array $data): User
    {
        $inventoryId = (int) ($data['inventory_id'] ?? self::DEFAULT_INVENTORY_ID);
        if (!InventoryType::whereKey($inventoryId)->where('is_active', 1)->exists()) {
            $this->reject(422, 'INVENTORY_UNAVAILABLE', 'The requested inventory is unavailable.');
        }

        $hash = $data['password_hash'] ?? null;
        if ($hash !== null) {
            $info = password_get_info($hash);
            $cost = (int) ($info['options']['cost'] ?? 0);
            if (config('hashing.driver', 'bcrypt') !== 'bcrypt'
                || $info['algoName'] !== 'bcrypt' || $cost < 10 || $cost > 14
                || !preg_match('/^\$2y\$\d{2}\$[.\/A-Za-z0-9]{53}$/D', $hash)) {
                $this->reject(422, 'UNSUPPORTED_PASSWORD_HASH', 'The source password hash is not compatible.');
            }
        }

        $user = new User([
            'name' => trim($data['first_name'].' '.($data['last_name'] ?? '')),
            'email' => $data['email'],
            'inventory_id' => $inventoryId,
            'is_customer' => 1,
            'is_active' => 1,
            'is_social' => $hash === null ? 1 : 0,
            'is_profile_complete' => 0,
            'is_pos_customer' => 0,
        ]);
        // A verified, compatible hash is copied verbatim. No plaintext or reversible credential is stored.
        $user->setRawAttributes(array_merge($user->getAttributes(), [
            'password' => $hash ?? Hash::make(Str::random(64)),
            'temp_password' => null,
        ]));
        $user->email_verified_at = now();
        $user->save();
        $user->assignRole('customer');
        return $user;
    }

    private function error(int $status, string $code, string $message, array $fields = []): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'error_code' => $code,
            'invalid_fields' => $fields,
        ], $status)->header('Cache-Control', 'no-store');
    }

    private function reject(int $status, string $code, string $message, array $fields = []): never
    {
        throw new HttpResponseException($this->error($status, $code, $message, $fields));
    }
}
