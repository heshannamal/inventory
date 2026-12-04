<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use domain\Facades\UserFacade\PermissionFacade;
use domain\Facades\UserFacade\RoleFacade;
use Illuminate\Http\Request;

class RolePermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('manage role permissions')) {
            $roles = RoleFacade::getAllActiveRoles();
            $permissions = PermissionFacade::getAllActivePermissions();
            return view('pages.settings.role_permissions.index', compact('roles', 'permissions'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Get associated permissions for a role in JSON format.
     */
    public function getRolePermissions(string $roleId)
    {
        if (auth()->user()->can('manage role permissions')) {
            try {
                $assignedPermissions = RoleFacade::getRolePermissions($roleId);
                return response()->json([
                    'status' => 'success',
                    'title' => 'Success',
                    'data' => $assignedPermissions
                ]);
            } catch (\Throwable $th) {
                return response()->json([
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => $th->getMessage()
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'title' => 'Error',
                'message' => 'Permission Error!'
            ]);
        }
    }

    /**
     * Sync permissions to the specified role.
     */
    public function store(Request $request)
    {
        if (auth()->user()->can('manage role permissions')) {
            $request->validate([
                'role_id' => 'required|exists:roles,id',
                'permissions' => 'nullable|array',
                'permissions.*' => 'string|exists:permissions,name',
            ]);

            try {
                $permissions = $request->input('permissions', []);
                RoleFacade::syncRolePermissions($request->role_id, $permissions);
                return redirect()->back()->with('success', 'Role Permissions Updated Successfully!');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }
}
