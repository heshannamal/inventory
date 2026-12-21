<?php

namespace domain\Services\UserService;

use App\Models\User;
use App\Services\DailyBalanceService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class UserService
{
    protected $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function getAllUsers()
    {
        return $this->user->with('roles', 'userGroups', 'userGroupDetail', 'inventoryTypes', 'inventoryTypeDetail')->get();
    }

    public function getSystemUsers()
    {
        return $this->user->with('roles', 'userGroups', 'userGroupDetail', 'inventoryTypes', 'inventoryTypeDetail')->whereHas('roles', function ($query) {
            $query->where('name', '!=', 'customer');
        })->get();
    }

    public function getPaginatedSystemUsers($request)
    {
        $search = $request->input('search');
        $roleId = $request->input('role_id');
        $userGroupId = $request->input('user_group_id');
        $inventoryTypeId = $request->input('inventory_type_id');
        $status = $request->input('status');
        $perPage = $request->input('per_page', 10);

        $query = $this->user->with('roles', 'userGroups', 'userGroupDetail', 'inventoryTypes', 'inventoryTypeDetail')
            ->whereHas('roles', function ($query) {
                $query->where('name', '!=', 'customer');
            });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($roleId && $roleId !== 'all') {
            $query->whereHas('roles', function ($q) use ($roleId) {
                $q->where('id', $roleId);
            });
        }

        if ($userGroupId && $userGroupId !== 'all') {
            $query->forUserGroup($userGroupId);
        }

        if ($inventoryTypeId && $inventoryTypeId !== 'all') {
            $query->forInventoryType($inventoryTypeId);
        }

        if ($status !== null && $status !== '' && $status !== 'all') {
            $query->where('is_active', (int) $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getUserById($id)
    {
        return $this->user->with('roles', 'userGroups', 'inventoryTypes')->find($id);
    }

    public function storeUser($data)
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        if (isset($data['profile_pic_file'])) {
            $file = $data['profile_pic_file'];
            $path = Storage::disk('public')->putFile('profile_pics', $file);
            $data['profile_pic'] = 'public/storage/' . $path;
        }

        $userGroupIds = $data['user_group_ids'] ?? (isset($data['user_group_id']) ? [$data['user_group_id']] : []);
        $userGroupIds = array_values(array_unique(array_filter(array_map('intval', (array) $userGroupIds), fn ($id) => $id > 0)));
        if (!empty($userGroupIds)) {
            $data['user_group_id'] = $userGroupIds[0];
        }

        $inventoryTypeIds = $data['inventory_type_ids'] ?? (isset($data['inventory_id']) ? [$data['inventory_id']] : []);
        $inventoryTypeIds = array_values(array_unique(array_filter(array_map('intval', (array) $inventoryTypeIds), fn ($id) => $id > 0)));
        $data['inventory_id'] = $inventoryTypeIds[0] ?? 0;

        $data['is_active'] = 1;
        $user = $this->user->create($data);

        $roles = $data['roles'] ?? (isset($data['role']) ? [$data['role']] : []);
        if (!empty($roles)) {
            $user->syncRoles(array_values(array_unique(array_filter((array) $roles))));
        }

        if (!empty($userGroupIds)) {
            $user->syncUserGroups($userGroupIds);
        }

        if (!empty($inventoryTypeIds)) {
            $user->syncInventoryTypes($inventoryTypeIds);
        }

        if (!empty($data['sync_daily_balance_permissions'])) {
            $this->syncDailyBalancePermissions($user, $data);
        }

        return $user;
    }

    public function updateUser($data, $id)
    {
        $user = $this->getUserById($id);
        if (!$user) {
            return null;
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if (isset($data['profile_pic_file'])) {
            // Delete old file
            if (!empty($user->profile_pic)) {
                $relativePath = str_replace('storage/', '', $user->profile_pic);
                if (Storage::disk('public')->exists($relativePath)) {
                    Storage::disk('public')->delete($relativePath);
                }
            }

            $file = $data['profile_pic_file'];
            $path = Storage::disk('public')->putFile('profile_pics', $file);
            $data['profile_pic'] = 'public/storage/' . $path;
        }

        $hasUserGroupsPayload = array_key_exists('user_group_ids', $data) || array_key_exists('user_group_id', $data);
        $userGroupIds = null;
        if (array_key_exists('user_group_ids', $data)) {
            $userGroupIds = array_values(array_unique(array_filter(array_map('intval', (array) $data['user_group_ids']), fn ($gid) => $gid > 0)));
            $data['user_group_id'] = $userGroupIds[0] ?? null;
        } elseif (array_key_exists('user_group_id', $data)) {
            $userGroupIds = !empty($data['user_group_id']) ? [(int) $data['user_group_id']] : [];
        }

        $hasInventoryTypesPayload = array_key_exists('inventory_type_ids', $data) || array_key_exists('inventory_id', $data);
        $inventoryTypeIds = null;
        if (array_key_exists('inventory_type_ids', $data)) {
            $inventoryTypeIds = array_values(array_unique(array_filter(array_map('intval', (array) $data['inventory_type_ids']), fn ($iid) => $iid > 0)));
            $data['inventory_id'] = $inventoryTypeIds[0] ?? 0;
        } elseif (array_key_exists('inventory_id', $data)) {
            $inventoryTypeIds = !empty($data['inventory_id']) && (int) $data['inventory_id'] > 0 ? [(int) $data['inventory_id']] : [];
        }

        $user->update($data);

        if (array_key_exists('roles', $data)) {
            $roles = array_values(array_unique(array_filter((array) $data['roles'])));
            $user->syncRoles($roles);
        } elseif (isset($data['role'])) {
            $user->syncRoles([$data['role']]);
        }

        if ($hasUserGroupsPayload && $userGroupIds !== null) {
            $user->syncUserGroups($userGroupIds);
        }

        if ($hasInventoryTypesPayload && $inventoryTypeIds !== null) {
            $user->syncInventoryTypes($inventoryTypeIds);
        }

        if (!empty($data['sync_daily_balance_permissions'])) {
            $this->syncDailyBalancePermissions($user, $data);
        }

        return $user;
    }

    protected function syncDailyBalancePermissions(User $user, array $data): void
    {
        $map = [
            'can_open_daily_balance' => DailyBalanceService::PERM_OPEN,
            'can_close_daily_balance' => DailyBalanceService::PERM_CLOSE,
        ];

        foreach ($map as $field => $permName) {
            Permission::firstOrCreate(
                ['name' => $permName, 'guard_name' => 'web'],
                ['is_active' => 1]
            );

            if (!empty($data[$field])) {
                $user->givePermissionTo($permName);
            } else {
                $user->revokePermissionTo($permName);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function destroyUser($id)
    {
        $user = $this->getUserById($id);
        if ($user) {
            // Delete file
            if (!empty($user->profile_pic)) {
                $relativePath = str_replace('storage/', '', $user->profile_pic);
                if (Storage::disk('public')->exists($relativePath)) {
                    Storage::disk('public')->delete($relativePath);
                }
            }
            return $user->delete();
        }
        return false;
    }
}
