<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Testing\TestResponse;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DirectLoginTest extends TestCase
{
    private const KEY = 'inventory_products_api';
    private const TOKEN = 'test-only-system-api-token-at-least-32-characters';

    protected function setUp(): void
    {
        parent::setUp();

        // Inventory's User and InventoryType models explicitly use "mysql".
        // Give that connection an isolated in-memory SQLite fixture, never live data.
        config([
            'database.connections.mysql' => [
                'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
                'foreign_key_constraints' => true,
            ],
            'database.default' => 'mysql',
            'cache.default' => 'array',
            'hashing.driver' => 'bcrypt',
            'direct_login.providers.baddies.api_key' => self::KEY,
            'direct_login.providers.baddies.inventory_id' => 1,
            'direct_login.providers.baddies.import_password_hash' => true,
        ]);
        DB::purge('mysql');
        DB::setDefaultConnection('mysql');

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('password');
            $t->string('temp_password')->nullable();
            $t->timestamp('email_verified_at')->nullable();
            $t->unsignedBigInteger('inventory_id')->nullable();
            $t->unsignedBigInteger('user_group_id')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('is_customer')->default(true);
            $t->boolean('is_social')->default(false);
            $t->boolean('is_profile_complete')->default(false);
            $t->boolean('is_pos_customer')->default(false);
            $t->string('profile_pic')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('customer_details', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('first_name');
            $t->string('last_name')->nullable();
            $t->string('phone_number')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('inventory_types', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->boolean('is_active'); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('user_groups', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('inventory_type_user', function (Blueprint $t) {
            $t->unsignedBigInteger('inventory_type_id'); $t->unsignedBigInteger('user_id'); $t->timestamps();
        });
        Schema::create('user_group_user', function (Blueprint $t) {
            $t->unsignedBigInteger('user_group_id'); $t->unsignedBigInteger('user_id'); $t->timestamps();
        });
        Schema::create('system_a_p_i_s', function (Blueprint $t) {
            $t->id(); $t->string('api_key'); $t->string('api_token'); $t->boolean('is_active');
            $t->timestamps(); $t->softDeletes();
        });
        Schema::create('personal_access_tokens', function (Blueprint $t) {
            $t->id(); $t->morphs('tokenable'); $t->string('name'); $t->string('token', 64)->unique();
            $t->text('abilities')->nullable(); $t->timestamp('last_used_at')->nullable();
            $t->timestamp('expires_at')->nullable(); $t->timestamps();
        });
        foreach (['roles', 'permissions'] as $table) {
            Schema::create($table, function (Blueprint $t) {
                $t->id(); $t->string('name'); $t->string('guard_name'); $t->timestamps();
            });
        }
        Schema::create('model_has_roles', function (Blueprint $t) {
            $t->unsignedBigInteger('role_id'); $t->morphs('model');
        });
        Schema::create('model_has_permissions', function (Blueprint $t) {
            $t->unsignedBigInteger('permission_id'); $t->morphs('model');
        });
        Schema::create('role_has_permissions', function (Blueprint $t) {
            $t->unsignedBigInteger('role_id'); $t->unsignedBigInteger('permission_id');
        });

        (require database_path('migrations/2026_12_21_180000_create_direct_login_tables.php'))->up();

        Role::create(['name' => 'customer', 'guard_name' => 'web']);
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        DB::table('inventory_types')->insert([
            ['id' => 1, 'name' => 'Baddies Shop', 'is_active' => true],
            ['id' => 2, 'name' => 'Existing Shop', 'is_active' => true],
        ]);
        DB::table('system_a_p_i_s')->insert(['api_key' => self::KEY, 'api_token' => self::TOKEN, 'is_active' => true]);
    }

    private function send(array $overrides = [], ?string $nonce = null, ?string $timestamp = null, bool $badSignature = false, string $key = self::KEY, string $apiToken = self::TOKEN, ?string $signatureToken = null): TestResponse
    {
        $payload = array_replace([
            'provider' => 'baddies', 'external_customer_id' => '125', 'email' => 'customer@example.test',
            'first_name' => 'Test', 'last_name' => 'Customer', 'email_verified' => true,
        ], $overrides);
        $body = json_encode($payload, JSON_THROW_ON_ERROR);
        $nonce ??= bin2hex(random_bytes(24));
        $timestamp ??= (string) time();
        $signature = hash_hmac('sha256', $timestamp."\n".$nonce."\n".$body, $signatureToken ?? $apiToken);

        return $this->call('POST', '/api/v1/auth/direct-login', [], [], [], [
            'CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json',
            'HTTP_API_KEY' => $key, 'HTTP_API_TOKEN' => $apiToken,
            'HTTP_X_DIRECT_LOGIN_TIMESTAMP' => $timestamp,
            'HTTP_X_DIRECT_LOGIN_NONCE' => $nonce,
            'HTTP_X_DIRECT_LOGIN_SIGNATURE' => $badSignature ? str_repeat('0', 64) : $signature,
        ], $body);
    }

    private function existing(bool $verified = true, string $role = 'customer'): User
    {
        $user = User::create([
            'name' => 'Existing Customer', 'email' => 'customer@example.test',
            'password' => Hash::make('existing-secret'), 'is_active' => 1,
            'is_customer' => 1, 'inventory_id' => 2,
        ]);
        $user->email_verified_at = $verified ? now() : null;
        $user->save();
        $user->assignRole($role);
        return $user;
    }

    public function test_new_customer_copies_hash_without_rehash_and_logs_in(): void
    {
        $hash = password_hash('training-secret', PASSWORD_BCRYPT, ['cost' => 10]);
        $result = $this->send(['password_hash' => $hash])->assertOk()
            ->assertJsonPath('data.is_new_customer', true)->assertJsonPath('data.roles.0', 'customer')
            ->assertJsonPath('data.user.inventory_id', 1);
        $user = User::firstOrFail();
        self::assertSame($hash, $user->getRawOriginal('password'));
        self::assertTrue(Hash::check('training-secret', $user->password));
        self::assertNull($user->temp_password);
        $this->assertDatabaseHas('customer_details', ['user_id' => $user->id, 'first_name' => 'Test']);
        $this->assertDatabaseHas('customer_identity_links', ['external_customer_id' => '125', 'user_id' => $user->id]);
        $this->withToken($result->json('data.token'))->getJson('/api/v1/auth/me')->assertOk()
            ->assertJsonPath('data.user.id', $user->id);
        $this->postJson('/api/v1/auth/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_existing_customer_reuses_identity_and_preserves_password(): void
    {
        $user = $this->existing();
        $hash = $user->password;
        $this->send(['password_hash' => password_hash('different', PASSWORD_BCRYPT, ['cost' => 10])])
            ->assertOk()->assertJsonPath('data.user.id', $user->id)->assertJsonPath('data.is_new_customer', false)
            ->assertJsonPath('data.user.inventory_id', 2);
        $this->send()->assertOk()->assertJsonPath('data.user.id', $user->id);
        self::assertSame($hash, $user->fresh()->password);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('customer_identity_links', 1);
        $this->assertDatabaseCount('customer_details', 1);
    }

    public function test_unverified_existing_account_requires_local_password_proof_once(): void
    {
        $user = $this->existing(false);
        $this->send()->assertStatus(409)->assertJsonPath('error_code', 'ACCOUNT_LINK_VERIFICATION_REQUIRED');
        $this->send(['existing_account_password' => 'wrong'])->assertStatus(409);
        $this->send(['existing_account_password' => 'existing-secret'])->assertOk()
            ->assertJsonPath('data.user.id', $user->id);
        $this->send()->assertOk();
    }

    public function test_unverified_source_and_invalid_signatures_do_not_provision_customers(): void
    {
        $this->send(['email_verified' => false])->assertForbidden()->assertJsonPath('error_code', 'EMAIL_VERIFICATION_REQUIRED');
        $this->send(badSignature: true)->assertUnauthorized();
        $this->send(timestamp: (string) (time() - 600))->assertUnauthorized();
        $this->send(key: 'invalid')->assertUnauthorized();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_replayed_requests_and_conflicting_identities_are_rejected(): void
    {
        $nonce = bin2hex(random_bytes(24));
        $this->send(nonce: $nonce)->assertOk();
        $this->send(nonce: $nonce)->assertStatus(409)->assertJsonPath('error_code', 'REPLAYED_REQUEST');
        $this->send(['external_customer_id' => '126'])->assertStatus(409)->assertJsonPath('error_code', 'IDENTITY_CONFLICT');
        $this->send(['email' => 'changed@example.test'])->assertStatus(409)->assertJsonPath('error_code', 'IDENTITY_CONFLICT');
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_staff_and_inactive_accounts_are_not_authenticated(): void
    {
        $user = $this->existing(true, 'admin');
        $this->send()->assertForbidden()->assertJsonPath('error_code', 'ACCOUNT_UNAVAILABLE');
        $user->syncRoles(['customer']);
        $user->update(['is_active' => 0]);
        $this->send()->assertForbidden();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_unconfigured_provider_and_invalid_imported_hash_fail_closed(): void
    {
        DB::table('system_a_p_i_s')->insert(['api_key' => 'other_api', 'api_token' => self::TOKEN, 'is_active' => true]);
        $this->send(key: 'other_api')->assertForbidden();
        $this->send(['provider' => 'another-site'])->assertForbidden();
        $this->send(['password_hash' => 'plaintext'])->assertStatus(422)->assertJsonPath('error_code', 'UNSUPPORTED_PASSWORD_HASH');
        $this->assertDatabaseCount('users', 0);
        $this->send(['password_hash' => null])->assertOk();
        self::assertNotEmpty(User::firstOrFail()->password);
    }
    public function test_signatures_follow_the_current_system_api_token(): void
    {
        $rotated = 'rotated-test-system-api-token-at-least-32-characters';
        DB::table('system_a_p_i_s')->where('api_key', self::KEY)->update(['api_token' => $rotated]);

        $this->send()->assertUnauthorized();
        $this->send(apiToken: $rotated, signatureToken: self::TOKEN)
            ->assertUnauthorized()->assertJsonPath('error_code', 'INVALID_SIGNATURE');
        $this->send(apiToken: $rotated)->assertOk();
        $this->assertDatabaseCount('users', 1);
    }

}
