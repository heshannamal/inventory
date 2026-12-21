<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use domain\Facades\InventoryFacade\InventoryTypeFacade;
use domain\Facades\UserFacade\RoleFacade;
use domain\Facades\UserFacade\UserFacade;
use domain\Facades\UserFacade\UserGroupFacade;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('manage users')) {
            $users = UserFacade::getSystemUsers();
            $roles = RoleFacade::getActiveSystemRoles();
            $userGroups = UserGroupFacade::getActiveGroups();
            $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
            return view('pages.settings.users.index', compact('users', 'roles', 'userGroups', 'inventoryTypes'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        if (auth()->user()->can('create users')) {
            try {
                UserFacade::storeUser($request->all());
                return redirect()->back()->with('success', 'User Saved Successfully!');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (auth()->user()->can('edit users')) {
            $user = UserFacade::getUserById($id);
            if (!$user) {
                return redirect()->route('users.index')->with('error', 'User not found.');
            }
            $roles = RoleFacade::getActiveSystemRoles();
            $userGroups = UserGroupFacade::getActiveGroups();
            $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
            return view('pages.settings.users.edit', compact('user', 'roles', 'inventoryTypes', 'userGroups'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, string $id)
    {
        if (auth()->user()->can('edit users')) {
            try {
                UserFacade::updateUser($request->all(), $id);
                return redirect()->route('users.index')->with('success', 'User Updated Successfully!');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (auth()->user()->can('delete users')) {
            try {
                UserFacade::destroyUser($id);
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => 'User Deleted Successfully!']);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    /**
     * Get paginated users for AJAX (JSON).
     */
    public function getUsers(Request $request)
    {
        if (auth()->user()->can('manage users')) {
            $users = UserFacade::getPaginatedSystemUsers($request);
            
            $mappedData = collect($users->items())->map(function ($u) {
                $roleNames = $u->getRoleNames()->values()->toArray();
                $userGroupNames = $u->userGroups->pluck('name')->values()->toArray();
                if (empty($userGroupNames) && $u->userGroupDetail) {
                    $userGroupNames = [$u->userGroupDetail->name];
                }
                $inventoryTypeNames = $u->inventoryTypes->pluck('name')->values()->toArray();
                if (empty($inventoryTypeNames) && $u->inventoryTypeDetail) {
                    $inventoryTypeNames = [$u->inventoryTypeDetail->name];
                }
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'role' => !empty($roleNames) ? implode(', ', $roleNames) : 'N/A',
                    'roles' => $roleNames,
                    'user_group' => !empty($userGroupNames) ? implode(', ', $userGroupNames) : 'None',
                    'user_groups' => $userGroupNames,
                    'inventory_type' => !empty($inventoryTypeNames) ? implode(', ', $inventoryTypeNames) : 'None',
                    'inventory_types' => $inventoryTypeNames,
                    'profile_pic_url' => $u->profile_pic_url,
                    'is_active' => $u->is_active,
                    'edit_url' => route('users.edit', $u->id)
                ];
            });

            return response()->json([
                'data' => $mappedData,
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem(),
            ]);
        } else {
            return response()->json(['error' => 'Permission Error!'], 403);
        }
    }

    /**
     * Toggle status.
     */
    public function change_status(Request $request, $id)
    {
        if (auth()->user()->can('edit users')) {
            try {
                $user = UserFacade::updateUser($request->only('is_active'), $id);
                $activeStatus = $user->is_active == 1 ? 'Activated' : 'Deactivated';
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => "User $activeStatus Successfully!"]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }
}
