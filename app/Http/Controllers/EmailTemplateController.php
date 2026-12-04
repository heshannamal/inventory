<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailTemplateRequest;
use domain\Facades\EmailTemplateFacade\EmailTemplateFacade;
use domain\Facades\UserFacade\RoleFacade;
use domain\Facades\UserFacade\UserFacade;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->can('manage email templates')) {
            $emailTemplates = EmailTemplateFacade::getAllTemplates();
            $users = UserFacade::getSystemUsers();
            return view('pages.settings.email_template.index', compact('emailTemplates', 'users'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmailTemplateRequest $request)
    {
        if (auth()->user()->can('create email templates')) {
            EmailTemplateFacade::storeEmailTemplate($request->all());
            return redirect()->back()->with('success', 'Email Template Saved Successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (auth()->user()->can('edit email templates')) {
            try {
                $template = EmailTemplateFacade::getTemplateById($id);
                return response()->json(['status' => 'success', 'title' => 'Success', 'data' => $template]);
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
    public function update(EmailTemplateRequest $request, string $id)
    {
        if (auth()->user()->can('edit email templates')) {
            try {
                EmailTemplateFacade::updateEmailTemplate($request->all(), $id);
                return redirect()->back()->with('success', 'Email Template Updated Successfully!');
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
        if (auth()->user()->can('delete email templates')) {
            try {
                EmailTemplateFacade::destroyEmailTemplate($id);
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => 'Email Template Deleted Successfully!']);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    /**
     * Change active status of the template.
     */
    public function change_status(Request $request, $id)
    {
        if (auth()->user()->can('edit email templates')) {
            try {
                $templateData = EmailTemplateFacade::updateEmailTemplate($request->all(), $id);
                $activeStatus = $templateData->is_active == 1 ? 'Activated' : 'Deactivated';
                return response()->json(['status' => 'success', 'title' => 'Success', 'message' => "Email Template $activeStatus Successfully!"]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!']);
        }
    }

    public function get_email_template_users($id)
    {
        $roles = RoleFacade::getActiveSystemRolesWithUsers();

        // Group selected users by type
        $selected = EmailTemplateFacade::getTemplateUsers($id)
            ->groupBy('type')
            ->map(function ($group) {
                return $group->pluck('user_id')->map(fn($id) => (string) $id)->toArray(); // ensure it's string for JS
            });

        $selectedUsers = [
            'to' => $selected->get(0, []),
            'cc' => $selected->get(1, []),
            'bcc' => $selected->get(2, []),
        ];

        $template = EmailTemplateFacade::getTemplateById($id);

        return response()->json([
            'groups' => $roles,
            'selectedUsers' => $selectedUsers,
            'template_id' => $id,
            'template' => $template,
        ]);
    }

    public function update_email_template_users(Request $request, $id)
    {
        if (auth()->user()->can('edit email templates')) {
            try {
                $toUserIds = $request->input('to_user_ids', []);
                $ccUserIds = $request->input('cc_user_ids', []);
                $bccUserIds = $request->input('bcc_user_ids', []);

                // Update the template itself with custom email flags
                EmailTemplateFacade::updateEmailTemplate([
                    'is_custom_to' => $request->input('is_custom_to', 0),
                    'is_custom_cc' => $request->input('is_custom_cc', 0),
                    'is_custom_bcc' => $request->input('is_custom_bcc', 0),
                ], $id);

                EmailTemplateFacade::updateTemplateUsers($id, $toUserIds, $ccUserIds, $bccUserIds);

                return redirect()->back()->with('success', 'Email Template Users Updated Successfully!');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }
}
