<?php

namespace domain\Services\NotificationService;

use App\Models\Notification;
use App\Models\NotificationTemplate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NotificationService
{
    protected Notification $notification;

    public function __construct()
    {
        $this->notification = new Notification();
    }

    /**
     * Get paginated & filtered notifications for a user.
     */
    public function getUserNotifications(int $userId, array $filters = [], string $tab = 'all'): array
    {
        $perPage     = max(1, min((int) ($filters['per_page'] ?? 20), 100));
        $page        = max(1, (int) ($filters['page'] ?? 1));
        $filterGroup = trim((string) ($filters['filter_group'] ?? ''));
        $filterDate  = trim((string) ($filters['filter_date'] ?? ''));
        $search      = trim((string) ($filters['search'] ?? ''));

        $query = $this->notification
            ->with(['orderDetails.salesChannel', 'orderDetails.userDetails', 'inventoryOrder.inventoryType'])
            ->where('user_id', $userId)
            ->where('is_active', 1);

        if ($tab === 'unread') {
            $query->where('is_read', 0);
        } elseif ($tab === 'marked') {
            $query->where('is_mark', 1);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('notification_title', 'like', "%{$search}%")
                    ->orWhere('modal_title', 'like', "%{$search}%")
                    ->orWhere('notification_message', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($filterDate !== '') {
            $query->whereDate('created_at', $filterDate);
        } elseif ($filterGroup !== '') {
            switch ($filterGroup) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', Carbon::yesterday());
                    break;
                case 'this_month':
                    $query->whereYear('created_at', Carbon::now()->year)
                        ->whereMonth('created_at', Carbon::now()->month);
                    break;
                case 'this_year':
                    $query->whereYear('created_at', Carbon::now()->year);
                    break;
            }
        }

        $query->latest();

        $total         = $query->count();
        $offset        = ($page - 1) * $perPage;
        $notifications = $query->skip($offset)->take($perPage)->get();

        $items = [];
        foreach ($notifications as $notification) {
            $items[] = $this->formatNotificationItem($notification);
        }

        return [
            'data' => $items,
            'pagination' => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => max(1, (int) ceil($total / $perPage)),
                'from'         => $total > 0 ? $offset + 1 : 0,
                'to'           => min($offset + $perPage, $total),
            ],
            'active_filter' => $filterDate !== '' ? $filterDate : $filterGroup,
        ];
    }

    /**
     * Get badge counts for All, Unread, and Marked tabs.
     */
    public function getInitialCounts(int $userId): array
    {
        return [
            'all' => $this->notification
                ->where('user_id', $userId)
                ->where('is_active', 1)
                ->count(),
            'unread' => $this->notification
                ->where('user_id', $userId)
                ->where('is_active', 1)
                ->where('is_read', 0)
                ->count(),
            'marked' => $this->notification
                ->where('user_id', $userId)
                ->where('is_active', 1)
                ->where('is_mark', 1)
                ->count(),
        ];
    }

    /**
     * Get unread count for the navbar badge.
     */
    public function getUnreadCount(int $userId): int
    {
        return $this->notification
            ->where('user_id', $userId)
            ->where('is_active', 1)
            ->where('is_read', 0)
            ->count();
    }

    /**
     * Get single notification details + template modal footer & compiled routes.
     */
    public function getNotificationDetails(int $id, int $userId): ?array
    {
        $notification = $this->notification
            ->with(['user', 'orderDetails.salesChannel', 'orderDetails.userDetails', 'inventoryOrder.inventoryType'])
            ->where('id', $id)
            ->where('user_id', $userId)
            ->where('is_active', 1)
            ->first();

        if (!$notification) {
            return null;
        }

        $footerModal = null;
        if (!empty($notification->target_notification_field)) {
            $footerModal = NotificationTemplate::where('template_key', $notification->target_notification_field)->first();
        } elseif (!empty($notification->notification_template_id)) {
            $footerModal = NotificationTemplate::find($notification->notification_template_id);
        }

        $footerPayload = null;
        if ($footerModal) {
            $footerPayload = [
                'id'            => $footerModal->id,
                'template_key'  => $footerModal->template_key,
                'modal_footer'  => $footerModal->modal_footer,
                'confirm_route' => $this->renderRouteSnippet($footerModal->confirm_route),
                'reject_route'  => $this->renderRouteSnippet($footerModal->reject_route),
            ];
        }

        return [
            'notification'        => $notification,
            'notification_footer' => $footerPayload,
            'order_details'       => $notification->orderDetails,
            'inventory_order'     => $notification->inventoryOrder,
        ];
    }

    /**
     * Mark one or multiple notifications as read.
     */
    public function markAsRead(array $ids, int $userId): int
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (empty($cleanIds)) {
            return 0;
        }

        return $this->notification
            ->where('user_id', $userId)
            ->whereIn('id', $cleanIds)
            ->update(['is_read' => 1]);
    }

    /**
     * Mark one or multiple notifications as unread.
     */
    public function markAsUnread(array $ids, int $userId): int
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (empty($cleanIds)) {
            return 0;
        }

        return $this->notification
            ->where('user_id', $userId)
            ->whereIn('id', $cleanIds)
            ->update(['is_read' => 0]);
    }

    /**
     * Toggle starred (is_mark) state on a notification.
     */
    public function toggleStar(int $id, int $userId): ?Notification
    {
        $notification = $this->notification
            ->where('id', $id)
            ->where('user_id', $userId)
            ->where('is_active', 1)
            ->first();

        if (!$notification) {
            return null;
        }

        $notification->is_mark = $notification->is_mark ? 0 : 1;
        $notification->save();

        return $notification;
    }

    /**
     * Soft-deactivate a notification for the user.
     */
    public function deleteNotification(int $id, int $userId): bool
    {
        $notification = $this->notification
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$notification) {
            return false;
        }

        $notification->is_active = 0;
        $notification->save();

        return true;
    }

    /**
     * Format a notification record for the inbox UI.
     */
    protected function formatNotificationItem(Notification $notification): array
    {
        $created = Carbon::parse($notification->created_at);

        if ($created->isToday()) {
            $displayTime = $created->format('h:i A');
        } elseif ($created->isYesterday()) {
            $displayTime = 'Yesterday';
        } else {
            $displayTime = $created->format('d M Y');
        }

        $plainMessage = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $notification->notification_message, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));

        return [
            'id'           => $notification->id,
            'title'        => $notification->notification_title,
            'message'      => Str::limit($plainMessage, 140),
            'is_read'      => (bool) $notification->is_read,
            'created_at'   => $notification->created_at?->toIso8601String(),
            'display_time' => $displayTime,
            'source'       => $this->resolveSource($notification),
            'icon'         => $this->resolveIcon($notification),
            'icon_class'   => $this->resolveIconClass($notification),
            'badge'        => $this->resolveBadge($notification),
            'badge_red'    => (bool) $notification->is_urgent || $notification->category === 'inventory_order_rejected',
            'starred'      => (bool) $notification->is_mark,
            'category'     => $notification->category,
        ];
    }

    protected function resolveSource(Notification $notification): string
    {
        if ($notification->orderDetails && $notification->orderDetails->salesChannel) {
            return $notification->orderDetails->salesChannel->name;
        }

        if ($notification->inventoryOrder && $notification->inventoryOrder->inventoryType) {
            return $notification->inventoryOrder->inventoryType->name;
        }

        return match ($notification->category) {
            'order'                    => 'Order Management',
            'pos'                      => 'POS Orders',
            'inventory_order',
            'inventory_order_sent',
            'inventory_order_rejected' => 'Inventory Orders',
            'stock_adjustment'         => 'Stock Adjustment',
            'shipping'                 => 'Shipping Labels',
            'packing_slip'             => 'Packing Slips',
            'payment'                  => 'Payment Management',
            'customer'                 => 'Customer Management',
            default                    => $notification->order_id
                ? 'Order Management'
                : ($notification->inventory_order_id ? 'Inventory Orders' : 'System Notification'),
        };
    }

    protected function resolveIcon(Notification $notification): string
    {
        return match ($notification->category) {
            'order'                    => 'fas fa-shopping-cart',
            'pos'                      => 'fas fa-cash-register',
            'inventory_order'          => 'fas fa-boxes',
            'inventory_order_sent'     => 'fas fa-dolly',
            'inventory_order_rejected' => 'fas fa-exclamation-triangle',
            'stock_adjustment'         => 'fas fa-sliders-h',
            'shipping'                 => 'fas fa-shipping-fast',
            'packing_slip'             => 'fas fa-file-alt',
            'payment'                  => 'fas fa-dollar-sign',
            'customer'                 => 'fas fa-user',
            default                    => $notification->order_id
                ? 'fas fa-shopping-cart'
                : ($notification->inventory_order_id ? 'fas fa-boxes' : 'fas fa-bell'),
        };
    }

    protected function resolveIconClass(Notification $notification): string
    {
        if ($notification->is_urgent == 1 || $notification->category === 'inventory_order_rejected') {
            return 'icon-red';
        }

        if ($notification->is_read == 0) {
            return 'icon-teal';
        }

        return 'icon-gray';
    }

    protected function resolveBadge(Notification $notification): string
    {
        if ($notification->order_id) {
            return 'Order #' . str_pad((string) $notification->order_id, 4, '0', STR_PAD_LEFT);
        }

        if ($notification->inventory_order_id) {
            return 'Inv Order #' . str_pad((string) $notification->inventory_order_id, 4, '0', STR_PAD_LEFT);
        }

        if (is_array($notification->meta) && !empty($notification->meta['order_no'])) {
            return 'EC Order #' . $notification->meta['order_no'];
        }

        if (is_array($notification->meta) && !empty($notification->meta['ec_order_id'])) {
            return 'EC Order #' . $notification->meta['ec_order_id'];
        }

        if ($notification->shipping_label_id) {
            return 'Shipment #' . $notification->shipping_label_id;
        }

        if ($notification->stock_adjustment_id) {
            return 'Adjustment #' . $notification->stock_adjustment_id;
        }

        return '';
    }

    protected function renderRouteSnippet(?string $snippet): ?string
    {
        if (empty($snippet)) {
            return null;
        }

        $trimmed = trim($snippet);

        // Plain URL or relative path
        if (!str_contains($trimmed, '{{') && !str_contains($trimmed, '{!!')) {
            return $trimmed;
        }

        try {
            return trim(Blade::render($trimmed));
        } catch (\Throwable $e) {
            Log::error('Notification route snippet render failed', [
                'snippet' => $snippet,
                'error'   => $e->getMessage(),
            ]);
            return null;
        }
    }
}
