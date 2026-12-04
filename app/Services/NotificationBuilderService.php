<?php

namespace App\Services;

use App\Models\InventoryOrder;
use App\Models\Notification;
use App\Models\NotificationTemplate;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificationBuilderService
{
    /**
     * Persist a single notification record for one recipient user.
     */
    protected function send(string $title, ?string $modalTitle, string $message, array $meta): Notification
    {
        return Notification::create([
            'user_id'                   => $meta['user_id'],
            'notification_template_id'  => $meta['notification_template_id'] ?? null,
            'target_notification_field' => $meta['target_notification_field'] ?? null,
            'notification_title'        => $title,
            'modal_title'               => $modalTitle ?: null,
            'notification_message'      => $message,
            'category'                  => $meta['category'] ?? null,
            'order_id'                  => $meta['order_id'] ?? null,
            'inventory_order_id'        => $meta['inventory_order_id'] ?? null,
            'stock_adjustment_id'       => $meta['stock_adjustment_id'] ?? null,
            'shipping_label_id'         => $meta['shipping_label_id'] ?? null,
            'packing_slip_id'           => $meta['packing_slip_id'] ?? null,
            'action_url'                => $meta['action_url'] ?? null,
            'action_status'             => $meta['action_status'] ?? null,
            'is_urgent'                 => isset($meta['is_urgent']) ? (int) $meta['is_urgent'] : 0,
            'is_read'                   => isset($meta['is_read']) ? (int) $meta['is_read'] : 0,
            'is_mark'                   => isset($meta['is_mark']) ? (int) $meta['is_mark'] : 0,
            'is_active'                 => isset($meta['is_active']) ? (int) $meta['is_active'] : 1,
            'meta'                      => $meta['meta'] ?? null,
        ]);
    }

    /**
     * Replace {placeholder} tokens inside template text.
     */
    protected function applyReplacements(string $text, array $replacements): string
    {
        foreach ($replacements as $placeholder => $value) {
            if (is_scalar($value) || is_null($value)) {
                $text = str_replace((string) $placeholder, (string) ($value ?? ''), $text);
            }
        }

        return $text;
    }

    /**
     * Send notifications based on a configured NotificationTemplate key.
     *
     * @param string $templateKey  Unique template_key in notification_templates
     * @param array  $replacements Placeholder map e.g. ['{order_no}' => '0001']
     * @param array  $meta         Entity IDs, manual user_id/user_ids, category, action_url, etc.
     * @return bool
     */
    public function sendNotification(string $templateKey, array $replacements = [], array $meta = []): bool
    {
        $template = NotificationTemplate::with(['users' => function ($query) {
            $query->where('is_active', 1)->where('is_customer', 0);
        }])->where('template_key', $templateKey)->first();

        if (!$template) {
            Log::warning("Notification template key '{$templateKey}' not found.");
            return false;
        }

        if ((int) $template->is_active !== 1) {
            return true; // Template disabled
        }

        $body = html_entity_decode((string) ($template->notification_body ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $title      = $this->applyReplacements((string) $template->title, $replacements);
        $modalTitle = $this->applyReplacements((string) ($template->modal_title ?? $template->title), $replacements);
        $message    = $this->applyReplacements($body, $replacements);

        $userIds = $template->users->pluck('id')->map(fn ($id) => (int) $id)->toArray();

        // Manually passed recipient(s)
        if (!empty($meta['user_id'])) {
            $userIds[] = (int) $meta['user_id'];
        }
        if (!empty($meta['user_ids']) && is_array($meta['user_ids'])) {
            foreach ($meta['user_ids'] as $uid) {
                if (!empty($uid)) {
                    $userIds[] = (int) $uid;
                }
            }
        }

        // Dynamic option: Notify active system users belonging to the related inventory type
        if ((int) $template->notify_inventory_users === 1) {
            $inventoryTypeIds = $this->resolveInventoryTypeIds($meta);

            if (!empty($inventoryTypeIds)) {
                $inventoryUserIds = User::whereIn('inventory_id', $inventoryTypeIds)
                    ->where('is_active', 1)
                    ->where('is_customer', 0)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->toArray();

                $userIds = array_merge($userIds, $inventoryUserIds);
            }
        }

        // Dynamic option: Notify system user linked to the order/action
        if ((int) $template->notify_order_user === 1) {
            $actorIds = [];
            if (!empty($meta['actor_user_id'])) {
                $actorIds[] = (int) $meta['actor_user_id'];
            }
            if (!empty($meta['order_id'])) {
                $order = Order::find($meta['order_id']);
                if ($order && $order->user_id) {
                    $actorIds[] = (int) $order->user_id;
                }
            }

            if (!empty($actorIds)) {
                $validActorIds = User::whereIn('id', array_unique($actorIds))
                    ->where('is_active', 1)
                    ->where('is_customer', 0)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->toArray();

                $userIds = array_merge($userIds, $validActorIds);
            }
        }

        // Filter to valid, deduplicated IDs
        $uniqueUserIds = array_values(array_unique(array_filter($userIds)));

        if (empty($uniqueUserIds)) {
            return true;
        }

        $baseMeta = array_merge($meta, [
            'notification_template_id'  => $template->id,
            'target_notification_field' => $meta['target_notification_field'] ?? $template->template_key,
        ]);

        foreach ($uniqueUserIds as $userId) {
            $this->send($title, $modalTitle, $message, array_merge($baseMeta, [
                'user_id' => $userId,
            ]));
        }

        return true;
    }

    /**
     * Infer inventory_type_id(s) from meta, order, or inventory order.
     */
    protected function resolveInventoryTypeIds(array $meta): array
    {
        $ids = [];

        if (!empty($meta['inventory_type_id'])) {
            $ids[] = (int) $meta['inventory_type_id'];
        }
        if (!empty($meta['inventory_type_ids']) && is_array($meta['inventory_type_ids'])) {
            foreach ($meta['inventory_type_ids'] as $id) {
                if (!empty($id)) {
                    $ids[] = (int) $id;
                }
            }
        }
        if (empty($ids) && !empty($meta['order_id'])) {
            $order = Order::select('id', 'inventory_type_id')->find($meta['order_id']);
            if ($order && $order->inventory_type_id) {
                $ids[] = (int) $order->inventory_type_id;
            }
        }
        if (empty($ids) && !empty($meta['inventory_order_id'])) {
            $inventoryOrder = InventoryOrder::select('id', 'inventory_type_id')->find($meta['inventory_order_id']);
            if ($inventoryOrder && $inventoryOrder->inventory_type_id) {
                $ids[] = (int) $inventoryOrder->inventory_type_id;
            }
        }

        return array_values(array_unique(array_filter($ids)));
    }
}
