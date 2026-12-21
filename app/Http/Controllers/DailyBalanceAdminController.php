<?php

namespace App\Http\Controllers;

use App\Models\DailyBalance;
use App\Models\User;
use App\Services\DailyBalanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class DailyBalanceAdminController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can(DailyBalanceService::PERM_MANAGE)) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        // Ensure the permissions exist so toggles always work
        foreach ([
            DailyBalanceService::PERM_MANAGE,
            DailyBalanceService::PERM_OPEN,
            DailyBalanceService::PERM_CLOSE,
        ] as $permName) {
            Permission::firstOrCreate(
                ['name' => $permName, 'guard_name' => 'web'],
                ['is_active' => 1]
            );
        }

        $users = User::with(['roles.permissions', 'permissions', 'inventoryTypes', 'inventoryTypeDetail'])
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('is_customer')->orWhere('is_customer', '!=', 1);
            })
            ->where(function ($q) {
                $q->whereNull('is_pos_customer')->orWhere('is_pos_customer', '!=', 1);
            })
            ->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'customer');
            })
            ->orderBy('name')
            ->get()
            ->map(function (User $u) {
                $isSuperAdmin = $u->hasRole('super_admin');
                $directOpen = $u->hasDirectPermission(DailyBalanceService::PERM_OPEN);
                $directClose = $u->hasDirectPermission(DailyBalanceService::PERM_CLOSE);
                $viaRoleOpen = !$isSuperAdmin && $u->hasPermissionTo(DailyBalanceService::PERM_OPEN) && !$directOpen;
                $viaRoleClose = !$isSuperAdmin && $u->hasPermissionTo(DailyBalanceService::PERM_CLOSE) && !$directClose;

                $roleNames = $u->getRoleNames()->values()->toArray();
                $inventoryTypeNames = $u->inventoryTypes->pluck('name')->values()->toArray();
                if (empty($inventoryTypeNames) && $u->inventoryTypeDetail) {
                    $inventoryTypeNames = [$u->inventoryTypeDetail->name];
                }

                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'role' => !empty($roleNames) ? implode(', ', $roleNames) : 'Staff',
                    'roles' => $roleNames,
                    'inventory_type' => !empty($inventoryTypeNames) ? implode(', ', $inventoryTypeNames) : 'None',
                    'inventory_types' => $inventoryTypeNames,
                    'profile_pic_url' => $u->profile_pic_url,
                    'is_super_admin' => $isSuperAdmin,
                    'direct_open' => $directOpen,
                    'direct_close' => $directClose,
                    'via_role_open' => $viaRoleOpen,
                    'via_role_close' => $viaRoleClose,
                    'can_open' => $isSuperAdmin || $directOpen || $viaRoleOpen,
                    'can_close' => $isSuperAdmin || $directClose || $viaRoleClose,
                ];
            });

        $todayStatus = DailyBalanceService::getStatusPayload(auth()->user());

        return view('pages.settings.daily_balance.index', [
            'users' => $users,
            'todayStatus' => $todayStatus,
        ]);
    }

    public function toggleUserPermission(Request $request, $userId)
    {
        if (!auth()->user()->can(DailyBalanceService::PERM_MANAGE)) {
            return response()->json([
                'status' => 'error',
                'title' => 'Error',
                'message' => 'Permission Error!',
            ], 403);
        }

        $validated = $request->validate([
            'permission' => 'required|in:open daily balance,close daily balance',
            'granted' => 'required|boolean',
        ]);

        try {
            $user = User::findOrFail($userId);

            if ($user->hasRole('super_admin')) {
                return response()->json([
                    'status' => 'info',
                    'title' => 'Super Admin',
                    'message' => 'Super Admin always has full daily balance permissions.',
                ]);
            }

            Permission::firstOrCreate(
                ['name' => $validated['permission'], 'guard_name' => 'web'],
                ['is_active' => 1]
            );

            if ($validated['granted']) {
                $user->givePermissionTo($validated['permission']);
                $actionText = 'granted';
            } else {
                $user->revokePermissionTo($validated['permission']);
                $actionText = 'revoked';
            }

            app(PermissionRegistrar::class)->forgetCachedPermissions();

            $user->refresh();
            $stillViaRole = $user->can($validated['permission']) && !$user->hasDirectPermission($validated['permission']);
            $label = $validated['permission'] === DailyBalanceService::PERM_OPEN
                ? 'Open Daily Balance'
                : 'Close Daily Balance';

            $message = "{$label} permission {$actionText} for {$user->name}.";
            if (!$validated['granted'] && $stillViaRole) {
                $message .= ' Note: This user still inherits this permission from their assigned role.';
            }

            return response()->json([
                'status' => 'success',
                'title' => 'Success',
                'message' => $message,
                'can_effective' => $user->can($validated['permission']),
                'via_role' => $stillViaRole,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'title' => 'Error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getHistory(Request $request)
    {
        if (!auth()->user()->can(DailyBalanceService::PERM_MANAGE)) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        // Keep today's open record synced
        DailyBalanceService::syncTodayCashSales();

        $query = DailyBalance::with([
            'openedByUser:id,name',
            'openedAuthorizedByUser:id,name',
            'closedByUser:id,name',
            'closedAuthorizedByUser:id,name',
        ]);

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->input('end_date'));
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            if ($request->input('status') === 'open') {
                $query->where('is_open', 1)->where('is_closed', 0);
            } elseif ($request->input('status') === 'closed') {
                $query->where('is_closed', 1);
            }
        }

        $perPage = (int) $request->input('per_page', 15);
        $records = $query->orderByDesc('date')->paginate($perPage);

        $mapped = collect($records->items())->map(function (DailyBalance $b) {
            $expected = round((float) $b->opening_balance + (float) $b->cash_sales, 2);
            $closing = $b->closing_balance !== null ? round((float) $b->closing_balance, 2) : null;
            $variance = $closing !== null ? round($closing - $expected, 2) : null;

            return [
                'id' => $b->id,
                'date' => $b->date,
                'opening_balance' => round((float) $b->opening_balance, 2),
                'cash_sales' => round((float) $b->cash_sales, 2),
                'expected_balance' => $expected,
                'closing_balance' => $closing,
                'variance' => $variance,
                'status' => $b->is_closed ? 'Closed' : ($b->is_open ? 'Open' : 'Not Opened'),
                'opened_at' => $b->opened_at ? Carbon::parse($b->opened_at)->format('Y-m-d h:i A') : '-',
                'closed_at' => $b->closed_at ? Carbon::parse($b->closed_at)->format('Y-m-d h:i A') : '-',
                'opened_by' => $b->openedByUser->name ?? '-',
                'opened_authorized_by' => $b->openedAuthorizedByUser->name ?? '-',
                'closed_by' => $b->closedByUser->name ?? '-',
                'closed_authorized_by' => $b->closedAuthorizedByUser->name ?? '-',
                'closing_notes' => $b->closing_notes ?? '',
            ];
        });

        return response()->json([
            'data' => $mapped,
            'current_page' => $records->currentPage(),
            'last_page' => $records->lastPage(),
            'total' => $records->total(),
        ]);
    }
}
