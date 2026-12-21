<?php

namespace App\Services;

use App\Models\CustomerDetail;
use App\Models\InventoryType;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DirectLoginService
{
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
                'external_customer_id' => ['required', 'string', 'max:128', 'regex:/^[A-Za-z0-9_-]+$/D'],
                'first_name' => 'required|string|max:100',
                'last_name' => 'nullable|string|max:100',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:50',
                'email_verified' => 'required|boolean',
                'password_hash' => 'nullable|string|max:255',
                'existing_account_password' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                $this->reject(422, 'INVALID_REQUEST', 'Invalid customer details.', $validator->errors()->keys());
            }

            $data = $validator->validated();
            $provider = config('direct_login.providers.'.$data['provider']);
            $record = $request->attributes->get('api_record');

            if (!is_array($provider) || !$record
                || !hash_equals((string) ($provider['api_key'] ?? ''), (string) $record->api_key)
                || strlen((string) ($record->api_token ?? '')) < 32) {
                $this->reject(403, 'PROVIDER_NOT_AUTHORIZED', 'Direct login is not enabled for this provider.');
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
            $response = $connection->transaction(function () use ($connection, $data, $provider) {
                $links = $connection->table('customer_identity_links');
                $link = (clone $links)->where('provider', $data['provider'])
                    ->where('external_customer_id', $data['external_customer_id'])
                    ->lockForUpdate()->first();

                $new = false;
                if ($link) {
                    $user = User::withTrashed()->whereKey($link->user_id)->lockForUpdate()->first();
                    $this->requireCustomer($user);
                    if (Str::lower(trim($user->email)) !== $data['email']) {
                        $this->reject(409, 'IDENTITY_CONFLICT', 'The linked account email has changed. Contact support.');
                    }
                } else {
                    $matches = User::withTrashed()->whereRaw('LOWER(email) = ?', [$data['email']])
                        ->lockForUpdate()->get();

                    if ($matches->count() > 1) {
                        $this->reject(409, 'IDENTITY_CONFLICT', 'The customer account needs review.');
                    }

                    $user = $matches->first();
                    if ($user) {
                        $this->requireCustomer($user);
                        if ((clone $links)->where('provider', $data['provider'])
                            ->where('user_id', $user->id)->exists()) {
                            $this->reject(409, 'IDENTITY_CONFLICT', 'This account is already linked to a different identity.');
                        }

                        // An unverified existing local account could have been pre-registered
                        // by another person. Require proof of the existing shop password once.
                        if (!$user->email_verified_at && !$this->hasExistingAccountProof($data, $user)) {
                            $this->reject(409, 'ACCOUNT_LINK_VERIFICATION_REQUIRED', 'Verify ownership of the existing shop account before linking.');
                        }
                    } else {
                        $user = $this->createCustomer($data, $provider);
                        $new = true;
                    }

                    (clone $links)->insert([
                        'provider' => $data['provider'],
                        'external_customer_id' => $data['external_customer_id'],
                        'user_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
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

                $minutes = max(1, min(1440, (int) config('direct_login.token_minutes', 480)));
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
                    'external_customer_id' => $data['external_customer_id'],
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
        $skew = max(30, min(120, (int) config('direct_login.clock_skew_seconds', 120)));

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

        // Persist replay protection independently of application caches and login transactions.
        $nonces = DB::connection((new User)->getConnectionName())->table('direct_login_nonces');
        (clone $nonces)->where('expires_at', '<=', now())->delete();
        if (!(clone $nonces)->insertOrIgnore([
            'provider' => $provider,
            'nonce' => $nonce,
            'expires_at' => now()->addMinutes(5),
        ])) {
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

    private function createCustomer(array $data, array $provider): User
    {
        $inventoryId = (int) ($provider['inventory_id'] ?? 0);
        if (!InventoryType::whereKey($inventoryId)->where('is_active', 1)->exists()) {
            $this->reject(503, 'INVENTORY_UNAVAILABLE', 'The provider inventory is unavailable.');
        }

        $hash = $data['password_hash'] ?? null;
        if ($hash !== null) {
            $info = password_get_info($hash);
            $cost = (int) ($info['options']['cost'] ?? 0);
            if (empty($provider['import_password_hash']) || config('hashing.driver', 'bcrypt') !== 'bcrypt'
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
