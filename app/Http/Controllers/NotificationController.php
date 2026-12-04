<?php

namespace App\Http\Controllers;

use App\Http\Requests\NotificationTemplateRequest;
use domain\Facades\NotificationFacade\NotificationFacade;
use domain\Facades\NotificationFacade\NotificationTemplateFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | User Notification Inbox
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('pages.notifications.index');
    }

    public function getNotifications(Request $request)
    {
        $tab = $request->get('tab', 'all');
        if (!in_array($tab, ['all', 'unread', 'marked'], true)) {
            $tab = 'all';
        }

        $result = NotificationFacade::getUserNotifications(
            (int) Auth::id(),
            [
                'per_page'     => $request->get('per_page', 20),
                'page'         => $request->get('page', 1),
                'filter_group' => $request->get('filter_group', ''),
                'filter_date'  => $request->get('filter_date', ''),
                'search'       => $request->get('search', ''),
            ],
            $tab
        );

        return response()->json($result);
    }

    public function initialCount()
    {
        $counts = NotificationFacade::getInitialCounts((int) Auth::id());

        return response()->json([
            'status' => true,
            'data'   => $counts,
        ]);
    }

    public function unreadCount()
    {
        $count = NotificationFacade::getUnreadCount((int) Auth::id());

        return response()->json([
            'status'      => true,
            'unreadCount' => $count,
        ]);
    }

    public function getNotificationData($id)
    {
        $data = NotificationFacade::getNotificationDetails((int) $id, (int) Auth::id());

        if (!$data) {
            return response()->json([
                'status'  => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $data,
        ]);
    }

    public function markAsRead(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'status'  => false,
                'message' => 'No notifications selected.',
            ], 422);
        }

        $updated = NotificationFacade::markAsRead($ids, (int) Auth::id());

        return response()->json([
            'status'  => true,
            'updated' => $updated,
        ]);
    }

    public function markAsUnread(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'status'  => false,
                'message' => 'No notifications selected.',
            ], 422);
        }

        $updated = NotificationFacade::markAsUnread($ids, (int) Auth::id());

        return response()->json([
            'status'  => true,
            'updated' => $updated,
        ]);
    }

    public function toggleStar($id)
    {
        $notification = NotificationFacade::toggleStar((int) $id, (int) Auth::id());

        if (!$notification) {
            return response()->json([
                'status'  => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'id'      => $notification->id,
            'is_mark' => (bool) $notification->is_mark,
        ]);
    }

    public function delete($id)
    {
        $deleted = NotificationFacade::deleteNotification((int) $id, (int) Auth::id());

        if (!$deleted) {
            return response()->json([
                'status'  => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Notification deleted successfully.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Notification Templates & Settings (Admin Configuration)
    |--------------------------------------------------------------------------
    */

    public function settingsIndex()
    {
        if (!auth()->user()->can('manage notification templates')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        return view('pages.settings.notifications.settings');
    }

    public function getTemplatesData()
    {
        if (!auth()->user()->can('manage notification templates')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        $templates = NotificationTemplateFacade::getAllTemplates();

        return response()->json([
            'templates' => $templates,
        ]);
    }

    public function storeTemplate(NotificationTemplateRequest $request)
    {
        if (!auth()->user()->can('create notification templates')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        try {
            NotificationTemplateFacade::storeTemplate($request->validated());
            return redirect()->back()->with('success', 'Notification Template Created Successfully!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    public function editTemplate($id)
    {
        if (!auth()->user()->can('edit notification templates')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        $template = NotificationTemplateFacade::getTemplateById($id);
        if (!$template) {
            return response()->json(['status' => 'error', 'message' => 'Template not found!'], 404);
        }

        return response()->json($template);
    }

    public function updateTemplate(NotificationTemplateRequest $request, $id)
    {
        if (!auth()->user()->can('edit notification templates')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        try {
            $updated = NotificationTemplateFacade::updateTemplate($request->validated(), $id);
            if (!$updated) {
                return redirect()->back()->with('error', 'Notification template not found!');
            }

            return redirect()->back()->with('success', 'Notification Template Updated Successfully!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    public function destroyTemplate($id)
    {
        if (!auth()->user()->can('delete notification templates')) {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $deleted = NotificationTemplateFacade::destroyTemplate($id);
            if (!$deleted) {
                return response()->json(['status' => 'error', 'title' => 'Error', 'message' => 'Notification template not found!'], 404);
            }

            return response()->json([
                'status'  => 'success',
                'title'   => 'Success',
                'message' => 'Notification Template Deleted Successfully!',
            ]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()], 500);
        }
    }

    public function changeTemplateStatus(Request $request)
    {
        if (!auth()->user()->can('edit notification templates')) {
            return response()->json(['success' => false, 'message' => 'Permission Error!'], 403);
        }

        $request->validate([
            'id'     => 'required|integer|exists:notification_templates,id',
            'status' => 'required|integer|in:0,1',
        ]);

        $template = NotificationTemplateFacade::changeStatus($request->id, (int) $request->status);
        if (!$template) {
            return response()->json(['success' => false, 'message' => 'Template not found!'], 404);
        }

        $label = $template->is_active == 1 ? 'Activated' : 'Deactivated';

        return response()->json([
            'success' => true,
            'message' => "Notification Template {$label} Successfully!",
        ]);
    }

    public function getTemplateUsers($id)
    {
        if (!auth()->user()->can('manage notification templates')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $payload = NotificationTemplateFacade::getTemplateUsersWithRoles($id);
            return response()->json($payload);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    public function toggleTemplateUsers(Request $request)
    {
        if (!auth()->user()->can('edit notification templates')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        $request->validate([
            'template_id' => 'required|integer|exists:notification_templates,id',
            'user_ids'    => 'nullable|array',
            'user_ids.*'  => 'integer|exists:users,id',
        ]);

        try {
            NotificationTemplateFacade::syncTemplateUsers(
                $request->input('template_id'),
                $request->input('user_ids', []),
                [
                    'notify_inventory_users' => $request->has('notify_inventory_users') ? 1 : 0,
                    'notify_order_user'      => $request->has('notify_order_user') ? 1 : 0,
                ]
            );

            return redirect()->back()->with('success', 'Notification users updated successfully!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
        }
    }
}
