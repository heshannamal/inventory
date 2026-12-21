<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $connection = 'mysql'; // second DB connection
    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'temp_password',
        'profile_pic',
        'user_group_id',
        'inventory_id',
        'is_customer',
        'is_profile_complete',
        'is_social',
        'is_active',
        'is_pos_customer',
        'mobile',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'temp_password',
        'remember_token',
        'active_email',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $appends = ['profile_pic_url'];

    public function getProfilePicUrlAttribute()
    {
        $defaultImage = 'assets/img/user/default.png';

        if (!empty($this->profile_pic)) {
            return asset($this->profile_pic);
        }
        return asset($defaultImage);
    }

    /**
     * Override the can() method to allow super_admin to bypass all checks.
     *
     * @param  string  $ability
     * @param  array|mixed  $arguments
     * @return bool
     */
    public function can($ability, $arguments = []): bool
    {
        // If user has super_admin role, grant all permissions
        if ($this->hasRole('super_admin')) {
            return true;
        }

        return parent::can($ability, $arguments);
    }

    public function customerDetail()
    {
        return $this->hasOne(CustomerDetail::class, 'user_id', 'id');
    }

    public function inventoryTypeDetail()
    {
        return $this->belongsTo(InventoryType::class, 'inventory_id');
    }

    public function inventoryTypes()
    {
        return $this->belongsToMany(InventoryType::class, 'inventory_type_user', 'user_id', 'inventory_type_id')
            ->withTimestamps();
    }

    /**
     * Get all assigned inventory type IDs (pivot with fallback to legacy inventory_id column).
     *
     * @return array<int>
     */
    public function getInventoryTypeIds(): array
    {
        $ids = $this->relationLoaded('inventoryTypes')
            ? $this->inventoryTypes->pluck('id')->map(fn ($id) => (int) $id)->all()
            : $this->inventoryTypes()->pluck('inventory_types.id')->map(fn ($id) => (int) $id)->all();

        if (!empty($ids)) {
            return array_values(array_unique(array_filter($ids, fn ($id) => $id > 0)));
        }

        return !empty($this->inventory_id) && (int) $this->inventory_id > 0
            ? [(int) $this->inventory_id]
            : [];
    }

    public function getPrimaryInventoryTypeId(): ?int
    {
        $ids = $this->getInventoryTypeIds();
        if (!empty($ids)) {
            return $ids[0];
        }

        return !empty($this->inventory_id) && (int) $this->inventory_id > 0
            ? (int) $this->inventory_id
            : null;
    }

    public function hasInventoryType(int|string $inventoryTypeId): bool
    {
        return in_array((int) $inventoryTypeId, $this->getInventoryTypeIds(), true);
    }

    public function hasAnyInventoryType(array $inventoryTypeIds): bool
    {
        $normalized = array_map('intval', $inventoryTypeIds);
        return count(array_intersect($normalized, $this->getInventoryTypeIds())) > 0;
    }

    public function syncInventoryTypes(array $inventoryTypeIds): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $inventoryTypeIds), fn ($id) => $id > 0)));
        $this->inventoryTypes()->sync($ids);

        $primaryId = $ids[0] ?? 0;
        if ((int) ($this->inventory_id ?? 0) !== (int) $primaryId) {
            $this->inventory_id = $primaryId;
            $this->saveQuietly();
        }
        $this->unsetRelation('inventoryTypes');
    }

    public function scopeForInventoryType($query, $inventoryTypeId)
    {
        return $this->scopeForInventoryTypes($query, [(int) $inventoryTypeId]);
    }

    public function scopeForInventoryTypes($query, array $inventoryTypeIds)
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $inventoryTypeIds), fn ($id) => $id > 0)));
        if (empty($ids)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function ($q) use ($ids) {
            $q->whereHas('inventoryTypes', function ($sub) use ($ids) {
                $sub->whereIn('inventory_types.id', $ids);
            })->orWhere(function ($sub) use ($ids) {
                $sub->whereDoesntHave('inventoryTypes')
                    ->whereIn('users.inventory_id', $ids);
            });
        });
    }

    /**
     * Whether this user has unrestricted access to view/select all active inventory types.
     */
    public function canManageAllInventoryTypes(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin'])
            || $this->can('manage inventory type filter');
    }

    /**
     * Active inventory types this user is allowed to see/select.
     */
    public function getAccessibleInventoryTypes()
    {
        if ($this->canManageAllInventoryTypes()) {
            return InventoryType::where('is_active', 1)->orderBy('name')->get();
        }

        $assignedIds = $this->getInventoryTypeIds();
        if (empty($assignedIds)) {
            return collect();
        }

        return InventoryType::where('is_active', 1)
            ->whereIn('id', $assignedIds)
            ->orderBy('name')
            ->get();
    }

    /**
     * Whether an inventory-type selector/filter should be presented to this user
     * (either full permission OR multiple assigned active inventory types).
     */
    public function canSelectInventoryType(): bool
    {
        if ($this->canManageAllInventoryTypes()) {
            return true;
        }

        return $this->getAccessibleInventoryTypes()->count() > 1;
    }

    public function userGroupDetail()
    {
        return $this->belongsTo(UserGroup::class, 'user_group_id');
    }

    public function userGroups()
    {
        return $this->belongsToMany(UserGroup::class, 'user_group_user', 'user_id', 'user_group_id')
            ->withTimestamps();
    }

    /**
     * Get all assigned user group IDs (pivot with fallback to legacy user_group_id column).
     *
     * @return array<int>
     */
    public function getUserGroupIds(): array
    {
        $ids = $this->relationLoaded('userGroups')
            ? $this->userGroups->pluck('id')->map(fn ($id) => (int) $id)->all()
            : $this->userGroups()->pluck('user_groups.id')->map(fn ($id) => (int) $id)->all();

        if (!empty($ids)) {
            return array_values(array_unique($ids));
        }

        return !empty($this->user_group_id) ? [(int) $this->user_group_id] : [];
    }

    public function hasUserGroup(int|string $groupId): bool
    {
        return in_array((int) $groupId, $this->getUserGroupIds(), true);
    }

    public function hasAnyUserGroup(array $groupIds): bool
    {
        $normalized = array_map('intval', $groupIds);
        return count(array_intersect($normalized, $this->getUserGroupIds())) > 0;
    }

    public function syncUserGroups(array $groupIds): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $groupIds), fn ($id) => $id > 0)));
        $this->userGroups()->sync($ids);

        $primaryId = $ids[0] ?? null;
        if ((int) ($this->user_group_id ?? 0) !== (int) ($primaryId ?? 0)) {
            $this->user_group_id = $primaryId;
            $this->saveQuietly();
        }
        $this->unsetRelation('userGroups');
    }

    public function scopeForUserGroup($query, $groupId)
    {
        $groupId = (int) $groupId;
        return $query->where(function ($q) use ($groupId) {
            $q->whereHas('userGroups', function ($sub) use ($groupId) {
                $sub->where('user_groups.id', $groupId);
            })->orWhere(function ($sub) use ($groupId) {
                $sub->whereDoesntHave('userGroups')
                    ->where('users.user_group_id', $groupId);
            });
        });
    }

    public function getRoleAttribute()
    {
        return $this->getRoleNames()->first();
    }

    public function getRoleNamesListAttribute(): string
    {
        $names = $this->getRoleNames();
        return $names->isNotEmpty() ? $names->implode(', ') : 'N/A';
    }

    /**
     * Determine whether the user holds only the customer role (no system roles).
     */
    public function isCustomerOnly(): bool
    {
        $roleNames = $this->getRoleNames();
        return $roleNames->isNotEmpty() && $roleNames->every(fn ($name) => $name === 'customer');
    }

    public function customerAddresses()
    {
        return $this->hasMany(CustomerAddress::class, 'user_id', 'id');
    }

    public function orderDetails()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function getOrderSummationAttribute()
    {
        $totalOrderCount = 0;
        $totalOrderPaidAmount = 0;

        foreach($this->orderDetails as $order){
            $totalOrderCount++;
            $totalOrderPaidAmount += $order->paid_amount;
        }

        return [
            'orders_count' => $totalOrderCount ?? 0,
            'orders_amount' => $totalOrderPaidAmount ?? 0.00
        ];
    }
}
