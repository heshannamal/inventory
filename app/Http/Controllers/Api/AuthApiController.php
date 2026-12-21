<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use domain\Facades\UserFacade\CustomerFacade;

class AuthApiController extends Controller
{
    public function directLogin(Request $request, \App\Services\DirectLoginService $service)
    {
        return $service->login($request);
    }

    /**
     * POST /api/v1/auth/login
     * Authenticate user credentials and return Sanctum Bearer token along with user info, roles, and permissions.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'The provided credentials do not match our records.',
            ], 401);
        }

        // Check if user account is active
        if (isset($user->is_active) && (int) $user->is_active !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is inactive. Please contact system administrator.',
            ], 403);
        }

        $customerData = CustomerFacade::getCustomerByUserId($user->id);

        if (!$customerData) {
            $fullName = $user->name ?? 'Customer';
            $nameParts = explode(' ', $fullName, 2);
            CustomerFacade::storeCustomer([
                'first_name' => $nameParts[0],
                'last_name' => $nameParts[1] ?? '',
                'email' => $request->email,
                'password' => $request->password,
                'inventory_id' => $user->inventory_id ?? 2,
            ]);
        }

        // Generate Sanctum API token
        $deviceName = $request->input('device_name', 'api_client');
        $token = $user->createToken($deviceName)->plainTextToken;

        // Maintain global auth() state for the remainder of this request as well
        Auth::setUser($user);
        if (function_exists('auth')) {
            auth()->setUser($user);
        }

        // Determine permissions list
        $permissions = $user->hasRole('super_admin')
            ? ['*']
            : $user->getAllPermissions()->pluck('name')->values()->toArray();

        return response()->json([
            'success' => true,
            'message' => 'User authenticated successfully.',
            'data'    => [
                'token_type'  => 'Bearer',
                'token'       => $token,
                'user'        => [
                    'id'                => $user->id,
                    'name'              => $user->name,
                    'first_name'        => $user->customerDetail->first_name ?? $user->name,
                    'email'             => $user->email,
                    'user_group_id'     => $user->user_group_id,
                    'user_group_ids'    => $user->getUserGroupIds(),
                    'user_groups'       => $user->userGroups()->select('user_groups.id', 'user_groups.name')->get()->map(fn ($g) => ['id' => $g->id, 'name' => $g->name])->values()->toArray(),
                    'inventory_id'      => $user->inventory_id,
                    'inventory_type_ids' => $user->getInventoryTypeIds(),
                    'inventory_types'   => $user->inventoryTypes()->select('inventory_types.id', 'inventory_types.name')->get()->map(fn ($t) => ['id' => $t->id, 'name' => $t->name])->values()->toArray(),
                    'profile_pic_url'   => $user->profile_pic_url,
                ],
                'roles'       => $user->getRoleNames()->values()->toArray(),
                'permissions' => $permissions,
            ],
        ]);
    }

    /**
     * POST /api/v1/auth/logout
     * Revoke current API token for authenticated user.
     */
    public function logout(Request $request)
    {
        $user = auth()->user() ?? $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated user.',
            ], 401);
        }

        // Revoke current token
        if ($user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'User logged out successfully and API token revoked.',
        ]);
    }

    /**
     * GET /api/v1/auth/me
     * Return profile, roles, and permissions of the currently authenticated user.
     */
    public function me(Request $request)
    {
        $user = auth()->user() ?? $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated user.',
            ], 401);
        }

        $permissions = $user->hasRole('super_admin')
            ? ['*']
            : $user->getAllPermissions()->pluck('name')->values()->toArray();

        return response()->json([
            'success' => true,
            'data'    => [
                'user'        => [
                    'id'                  => $user->id,
                    'name'                => $user->name,
                    'first_name'          => $user->customerDetail->first_name ?? $user->name,
                    'email'               => $user->email,
                    'user_group_id'       => $user->user_group_id,
                    'user_group_ids'      => $user->getUserGroupIds(),
                    'user_groups'         => $user->userGroups()->select('user_groups.id', 'user_groups.name')->get()->map(fn ($g) => ['id' => $g->id, 'name' => $g->name])->values()->toArray(),
                    'inventory_id'        => $user->inventory_id,
                    'inventory_type_ids'  => $user->getInventoryTypeIds(),
                    'inventory_types'     => $user->inventoryTypes()->select('inventory_types.id', 'inventory_types.name')->get()->map(fn ($t) => ['id' => $t->id, 'name' => $t->name])->values()->toArray(),
                    'is_active'           => $user->is_active,
                    'profile_pic_url'     => $user->profile_pic_url,
                ],
                'roles'       => $user->getRoleNames()->values()->toArray(),
                'permissions' => $permissions,
            ],
        ]);
    }

    /**
     * POST /api/v1/auth/register
     * Register a new customer user and return Sanctum Bearer token.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'f_name'   => 'required|string|max:255',
            'l_name'   => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $request->all();
        $data['first_name'] = $request->f_name;
        $data['last_name'] = $request->l_name;
        $data['inventory_id'] = $request->inventory_id ?? 2; // Default for customers

        $user = CustomerFacade::storeCustomer($data);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed.',
            ], 500);
        }

        $deviceName = $request->input('device_name', 'api_client');
        $token = $user->createToken($deviceName)->plainTextToken;

        Auth::setUser($user);
        if (function_exists('auth')) {
            auth()->setUser($user);
        }

        $permissions = $user->hasRole('super_admin')
            ? ['*']
            : $user->getAllPermissions()->pluck('name')->values()->toArray();

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'data'    => [
                'token_type' => 'Bearer',
                'token'      => $token,
                'user'       => [
                    'id'                => $user->id,
                    'name'              => $user->name,
                    'first_name'        => $user->customerDetail->first_name ?? $user->name,
                    'email'             => $user->email,
                    'user_group_id'     => $user->user_group_id,
                    'user_group_ids'    => $user->getUserGroupIds(),
                    'user_groups'       => $user->userGroups()->select('user_groups.id', 'user_groups.name')->get()->map(fn ($g) => ['id' => $g->id, 'name' => $g->name])->values()->toArray(),
                    'inventory_id'      => $user->inventory_id,
                    'inventory_type_ids' => $user->getInventoryTypeIds(),
                    'inventory_types'   => $user->inventoryTypes()->select('inventory_types.id', 'inventory_types.name')->get()->map(fn ($t) => ['id' => $t->id, 'name' => $t->name])->values()->toArray(),
                    'profile_pic_url'   => $user->profile_pic_url,
                ],
                'roles'       => $user->getRoleNames()->values()->toArray(),
                'permissions' => $permissions,
            ],
        ]);
    }

    /**
     * POST /api/v1/auth/social-login
     * Authenticate or register a social (Google) user and return Sanctum Bearer token.
     */
    public function socialLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            $data = [
                'first_name'   => $request->input('first_name', ''),
                'last_name'    => $request->input('last_name', ''),
                'email'        => $request->email,
                'inventory_id' => $request->inventory_id,
                'is_social'    => 1,
            ];
            $user = CustomerFacade::storeCustomer($data);
        }

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Social login failed.',
            ], 500);
        }

        $deviceName = $request->input('device_name', 'google_client');
        $token = $user->createToken($deviceName)->plainTextToken;

        Auth::setUser($user);
        if (function_exists('auth')) {
            auth()->setUser($user);
        }

        $permissions = $user->hasRole('super_admin')
            ? ['*']
            : $user->getAllPermissions()->pluck('name')->values()->toArray();

        return response()->json([
            'success' => true,
            'message' => 'Social authentication successful.',
            'data'    => [
                'token_type' => 'Bearer',
                'token'      => $token,
                'user'       => [
                    'id'                => $user->id,
                    'name'              => $user->name,
                    'first_name'        => $user->customerDetail->first_name ?? $user->name,
                    'email'             => $user->email,
                    'user_group_id'     => $user->user_group_id,
                    'user_group_ids'    => $user->getUserGroupIds(),
                    'user_groups'       => $user->userGroups()->select('user_groups.id', 'user_groups.name')->get()->map(fn ($g) => ['id' => $g->id, 'name' => $g->name])->values()->toArray(),
                    'inventory_id'      => $user->inventory_id,
                    'inventory_type_ids' => $user->getInventoryTypeIds(),
                    'inventory_types'   => $user->inventoryTypes()->select('inventory_types.id', 'inventory_types.name')->get()->map(fn ($t) => ['id' => $t->id, 'name' => $t->name])->values()->toArray(),
                    'profile_pic_url'   => $user->profile_pic_url,
                ],
                'roles'       => $user->getRoleNames()->values()->toArray(),
                'permissions' => $permissions,
            ],
        ]);
    }
}
