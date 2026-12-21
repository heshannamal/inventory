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

    public function previewTemplate($id)
    {
        if (!auth()->user()->can('manage notification templates')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        $template = NotificationTemplateFacade::getTemplateById($id);
        if (!$template) {
            return response()->json(['status' => 'error', 'message' => 'Template not found!'], 404);
        }

        $template->loadCount('users');

        $samplePlaceholders = [
            '{order_no}'           => '0142',
            '{customer_name}'      => 'Alex Morgan',
            '{order_total}'        => '184.50',
            '{items_count}'        => '3',
            '{created_by}'         => 'Jordan Lee',
            '{fulfilled_by}'       => 'Jordan Lee',
            '{cashier_name}'       => 'Jordan Lee',
            '{ec_order_id}'        => '5089',
            '{inventory_type}'     => 'Main Warehouse',
            '{sent_by}'            => 'Encore Cloud Admin',
            '{organization_name}'  => 'Encore Custom Athletics',
            '{inventory_order_no}' => '0084',
            '{order_type}'         => 'Custom',
            '{description}'        => 'Restock request for upcoming team order.',
            '{updated_by}'         => 'Jordan Lee',
            '{rejected_by}'        => 'Jordan Lee',
            '{reason}'             => 'Requested items are currently out of stock.',
            '{performed_by}'           => 'Jordan Lee',
            '{count}'                  => '5',
            '{business_date}'          => '12/18/2026',
            '{opening_balance}'        => '250.00',
            '{opened_by}'              => 'Jordan Lee',
            '{authorized_by}'          => 'Taylor Brooks',
            '{opened_at}'              => '12/18/2026, 08:30 am',
            '{cash_sales}'             => '620.00',
            '{cash_exchange_in}'       => '25.00',
            '{cash_refunds}'           => '45.00',
            '{expected_balance}'       => '850.00',
            '{closing_balance}'        => '850.00',
            '{variance_status}'        => 'Matched ($0.00)',
            '{card_sales}'             => '1,140.00',
            '{closed_by}'              => 'Jordan Lee',
            '{closed_at}'              => '12/18/2026, 06:15 pm',
            '{closing_notes}'          => 'Drawer balanced with no discrepancies.',
            '{return_no}'              => 'RET-20261218-0001',
            '{return_type}'            => 'Return & Refund',
            '{processed_by}'           => 'Jordan Lee',
            '{returned_items_count}'   => '2',
            '{return_credit_total}'    => '64.80',
            '{exchange_total}'         => '0.00',
            '{refunded_amount}'        => '64.80',
            '{additional_paid_amount}' => '0.00',
            '{settlement_method}'      => 'CASH',
            '{settlement_summary}'     => 'Refunded $64.80',
            '{net_order_total}'        => '119.70',
            '{notes}'                  => 'Customer returned wrong size.',
        ];

        $replacePlaceholders = function (?string $text) use ($samplePlaceholders): string {
            if ($text === null || $text === '') {
                return '';
            }
            return strtr($text, $samplePlaceholders);
        };

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'                     => $template->id,
                'name'                   => $template->name,
                'template_key'           => $template->template_key,
                'function_name'          => $template->function_name,
                'controller'             => $template->controller,
                'title'                  => $template->title,
                'rendered_title'         => $replacePlaceholders($template->title),
                'modal_title'            => $template->modal_title,
                'rendered_modal_title'   => $replacePlaceholders($template->modal_title ?: $template->title),
                'notification_body'      => $template->notification_body,
                'rendered_body'          => $replacePlaceholders($template->notification_body),
                'modal_footer'           => $template->modal_footer,
                'rendered_modal_footer'  => $replacePlaceholders($template->modal_footer),
                'confirm_route'          => $template->confirm_route,
                'reject_route'           => $template->reject_route,
                'description'            => $template->description,
                'is_active'              => (int) $template->is_active,
                'notify_inventory_users' => (int) ($template->notify_inventory_users ?? 0),
                'notify_order_user'      => (int) ($template->notify_order_user ?? 0),
                'users_count'            => (int) ($template->users_count ?? 0),
            ],
        ]);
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
