<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use domain\Facades\UserFacade\RoleFacade;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('manage user roles')) {
            $roles = RoleFacade::getAllRoles();
            return view('pages.settings.user_roles.index', compact('roles'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleRequest $request)
    {
        if (auth()->user()->can('create user roles')) {
            RoleFacade::storeRole($request->all());
            return redirect()->back()->with('success', 'User Role Saved Successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (auth()->user()->can('edit user roles')) {
            try {
                $role = RoleFacade::getRoleById($id);
                if ($role) {
                    return response()->json(['status' => 'success', 'title' => 'Success', 'data' => $role]);
                }
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Role not found.']);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleRequest $request, string $id)
    {
        if (auth()->user()->can('edit user roles')) {
            try {
                RoleFacade::updateRole($request->all(), $id);
                return redirect()->back()->with('success', 'User Role Updated Successfully!');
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
        if (auth()->user()->can('delete user roles')) {
            try {
                RoleFacade::destroyRole($id);
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => 'User Role Deleted Successfully!']);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    /**
     * Toggle status of role.
     */
    public function change_status(Request $request, $id)
    {
        if (auth()->user()->can('edit user roles')) {
            try {
                $role = RoleFacade::updateRole($request->only('is_active'), $id);
                $activeStatus = $role->is_active == 1 ? 'Activated' : 'Deactivated';
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => "User Role $activeStatus Successfully!"]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }
}
