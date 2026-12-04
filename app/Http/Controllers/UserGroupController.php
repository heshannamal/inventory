<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserGroupRequest;
use domain\Facades\UserFacade\UserGroupFacade;
use Illuminate\Http\Request;

class UserGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('manage user groups')) {
            $userGroups = UserGroupFacade::getAllGroups();
            return view('pages.settings.user_groups.index', compact('userGroups'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserGroupRequest $request)
    {
        if (auth()->user()->can('create user groups')) {
            UserGroupFacade::storeGroup($request->all());
            return redirect()->back()->with('success', 'User Group Saved Successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (auth()->user()->can('edit user groups')) {
            try {
                $group = UserGroupFacade::getGroupById($id);
                if ($group) {
                    return response()->json(['status' => 'success', 'title' => 'Success', 'data' => $group]);
                }
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'User Group not found.']);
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
    public function update(UserGroupRequest $request, string $id)
    {
        if (auth()->user()->can('edit user groups')) {
            try {
                UserGroupFacade::updateGroup($request->all(), $id);
                return redirect()->back()->with('success', 'User Group Updated Successfully!');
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
        if (auth()->user()->can('delete user groups')) {
            try {
                UserGroupFacade::destroyGroup($id);
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => 'User Group Deleted Successfully!']);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    /**
     * Toggle the status of a user group.
     */
    public function change_status(Request $request, $id)
    {
        if (auth()->user()->can('edit user groups')) {
            try {
                $group = UserGroupFacade::updateGroup($request->only('is_active'), $id);
                $activeStatus = $group->is_active == 1 ? 'Activated' : 'Deactivated';
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => "User Group $activeStatus Successfully!"]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }
}
