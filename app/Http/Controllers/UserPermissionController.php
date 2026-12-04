<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use domain\Facades\UserFacade\PermissionFacade;
use Illuminate\Http\Request;

class UserPermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('manage user permissions')) {
            return view('pages.settings.user_permissions.index');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Get paginated user permissions for AJAX (JSON).
     */
    public function getPermissions(Request $request)
    {
        if (auth()->user()->can('manage user permissions')) {
            $permissions = PermissionFacade::getAllPaginatedPermissions($request);
            
            $mappedData = collect($permissions->items())->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'guard_name' => $p->guard_name,
                    'is_active' => $p->is_active,
                ];
            });

            return response()->json([
                'data' => $mappedData,
                'current_page' => $permissions->currentPage(),
                'last_page' => $permissions->lastPage(),
                'per_page' => $permissions->perPage(),
                'total' => $permissions->total(),
                'from' => $permissions->firstItem(),
                'to' => $permissions->lastItem(),
            ]);
        } else {
            return response()->json(['error' => 'Permission Error!'], 403);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PermissionRequest $request)
    {
        if (auth()->user()->can('create user permissions')) {
            PermissionFacade::storePermission($request->all());
            return redirect()->back()->with('success', 'User Permission Saved Successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (auth()->user()->can('edit user permissions')) {
            try {
                $permission = PermissionFacade::getPermissionById($id);
                if ($permission) {
                    return response()->json(['status' => 'success', 'title' => 'Success', 'data' => $permission]);
                }
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission not found.']);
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
    public function update(PermissionRequest $request, string $id)
    {
        if (auth()->user()->can('edit user permissions')) {
            try {
                PermissionFacade::updatePermission($request->all(), $id);
                return redirect()->back()->with('success', 'User Permission Updated Successfully!');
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
        if (auth()->user()->can('delete user permissions')) {
            try {
                PermissionFacade::destroyPermission($id);
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => 'User Permission Deleted Successfully!']);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    /**
     * Toggle status of permission.
     */
    public function change_status(Request $request, $id)
    {
        if (auth()->user()->can('edit user permissions')) {
            try {
                $permission = PermissionFacade::updatePermission($request->only('is_active'), $id);
                $activeStatus = $permission->is_active == 1 ? 'Activated' : 'Deactivated';
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => "User Permission $activeStatus Successfully!"]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }
}
