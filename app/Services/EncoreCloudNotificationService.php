<?php

namespace App\Services;

use App\Models\EcEmailNotification;
use App\Models\EcNotification;
use App\Models\EcNotificationTemplate;
use App\Models\EcOrder;
use App\Models\EcUser;
use App\Models\InventoryAddedOrder;
use App\Models\InventoryType;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class EncoreCloudNotificationService
{
    /**
     * Cached column listing for encore_main.notifications.
     *
     * @var array<int, string>|null
     */
    protected static ?array $notificationColumns = null;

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
     * Return existing columns on encore_main.notifications so inserts work
     * cleanly across both local and production schemas.
     */
    protected function getNotificationColumns(): array
    {
        if (self::$notificationColumns === null) {
            self::$notificationColumns = Schema::connection('mysql2')->getColumnListing('notifications');
        }

        return self::$notificationColumns;
    }

    /**
     * Persist one notification row into Encore-Cloud's notifications table.
     */
    protected function persistNotification(string $title, ?string $modalTitle, string $message, array $meta): EcNotification
    {
        $columns = $this->getNotificationColumns();

        $candidate = [
            'notification_title'        => $title,
            'modal_title'               => $modalTitle ?: null,
            'notification_message'      => $message,
            'is_read'                   => isset($meta['is_read']) ? (int) $meta['is_read'] : 0,
            'user_id'                   => (int) $meta['user_id'],
            'order_id'                  => $meta['order_id'] ?? null,
            'active'                    => isset($meta['active']) ? (int) $meta['active'] : 1,
            'is_urgent'                 => isset($meta['is_urgent']) ? (int) $meta['is_urgent'] : 0,
            'is_payment'                => 0,
            'is_comment'                => 0,
            'is_mark'                   => 0,
            'is_order_edit'             => 0,
            'is_task_due'               => 0,
            'is_subtask_due'            => 0,
            'chatDiscussionStatus'      => 0,
            'new_notification'          => isset($meta['new_notification']) ? (int) $meta['new_notification'] : 1,
            'target_notification_field' => $meta['target_notification_field'] ?? null,
        ];

        $payload = array_intersect_key($candidate, array_flip($columns));

        return EcNotification::create($payload);
    }

    /**
     * Send an Encore-Cloud notification using a template stored in encore_main.notification_templates.
     */
    public function sendNotification(string $templateKey, array $replacements = [], array $meta = []): bool
    {
        $template = EcNotificationTemplate::with('users')
            ->where('template_key', $templateKey)
            ->whereNull('deleted_at')
            ->first();

        if (!$template) {
            Log::warning("Encore-Cloud notification template '{$templateKey}' not found in mysql2.");
            return false;
        }

        if ((int) ($template->status ?? 0) !== 1) {
            return true; // Disabled by Encore-Cloud admin
        }

        $body = html_entity_decode((string) ($template->notification_body ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $title      = $this->applyReplacements((string) ($template->title ?? ''), $replacements);
        $modalTitle = $this->applyReplacements((string) ($template->modal_title ?? $template->title ?? ''), $replacements);
        $message    = $this->applyReplacements($body, $replacements);

        $userIds = $template->users->pluck('id')->map(fn ($id) => (int) $id)->toArray();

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

        // Mirror Encore-Cloud NotificationBuilderService rep resolution
        if (!empty($meta['order_id']) && ((int) ($template->proccessing_rep ?? 0) === 1 || (int) ($template->sales_rep ?? 0) === 1)) {
            $ecOrder = EcOrder::find((int) $meta['order_id']);
            if ($ecOrder) {
                if ((int) ($template->proccessing_rep ?? 0) === 1 && !empty($ecOrder->order_procesing_user_id)) {
                    $userIds[] = (int) $ecOrder->order_procesing_user_id;
                }
                if ((int) ($template->sales_rep ?? 0) === 1 && !empty($ecOrder->user_id)) {
                    $userIds[] = (int) $ecOrder->user_id;
                }
            }
        }

        $candidateUserIds = array_values(array_unique(array_filter($userIds)));
        if (empty($candidateUserIds)) {
            return true;
        }

        // Only deliver to active Encore-Cloud users
        $activeUserIds = EcUser::whereIn('id', $candidateUserIds)
            ->where('active', 1)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        if (empty($activeUserIds)) {
            return true;
        }

        $baseMeta = array_merge($meta, [
            'target_notification_field' => $meta['target_notification_field'] ?? $template->template_key,
        ]);

        foreach ($activeUserIds as $userId) {
            $this->persistNotification($title, $modalTitle, $message, array_merge($baseMeta, [
                'user_id' => $userId,
            ]));
        }

        return true;
    }

    /**
     * Resolve active Encore-Cloud user emails assigned to an email_notifications template by type
     * (0 = TO, 1 = CC, 2 = BCC).
     */
    protected function getCloudTemplateEmailsByType(int $templateId, int $type): array
    {
        $userIds = DB::connection('mysql2')
            ->table('email_notification_template_users')
            ->where('template_id', $templateId)
            ->where('type', $type)
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        if (empty($userIds)) {
            return [];
        }

        return EcUser::whereIn('id', $userIds)
            ->where('active', 1)
            ->whereNotNull('email')
            ->pluck('email')
            ->toArray();
    }

    /**
     * Send an email to Encore-Cloud users based on a template in encore_main.email_notifications.
     */
    public function sendEmailNotification(string $templateKey, array $replacements = [], array $meta = []): bool
    {
        $template = EcEmailNotification::where('template_key', $templateKey)
            ->whereNull('deleted_at')
            ->first();

        if (!$template) {
            Log::warning("Encore-Cloud email template '{$templateKey}' not found in mysql2.");
            return false;
        }

        if ((int) ($template->active ?? 0) !== 1) {
            return true; // Disabled by Encore-Cloud admin
        }

        $to  = $this->getCloudTemplateEmailsByType((int) $template->id, 0);
        $cc  = $this->getCloudTemplateEmailsByType((int) $template->id, 1);
        $bcc = $this->getCloudTemplateEmailsByType((int) $template->id, 2);

        // Include explicit user_id / user_ids (e.g. inventory_added_orders.sent_by)
        $extraUserIds = [];
        if (!empty($meta['user_id'])) {
            $extraUserIds[] = (int) $meta['user_id'];
        }
        if (!empty($meta['user_ids']) && is_array($meta['user_ids'])) {
            foreach ($meta['user_ids'] as $uid) {
                if (!empty($uid)) {
                    $extraUserIds[] = (int) $uid;
                }
            }
        }

        // Mirror Encore-Cloud EmailNotificationBuilderService rep flags
        if (!empty($meta['order_id']) && ((int) ($template->proccessing_rep ?? 0) === 1 || (int) ($template->sales_rep ?? 0) === 1)) {
            $ecOrder = EcOrder::find((int) $meta['order_id']);
            if ($ecOrder) {
                if ((int) ($template->proccessing_rep ?? 0) === 1 && !empty($ecOrder->order_procesing_user_id)) {
                    $extraUserIds[] = (int) $ecOrder->order_procesing_user_id;
                }
                if ((int) ($template->sales_rep ?? 0) === 1 && !empty($ecOrder->user_id)) {
                    $extraUserIds[] = (int) $ecOrder->user_id;
                }
            }
        }

        $extraUserIds = array_values(array_unique(array_filter($extraUserIds)));
        if (!empty($extraUserIds)) {
            $extraEmails = EcUser::whereIn('id', $extraUserIds)
                ->where('active', 1)
                ->whereNotNull('email')
                ->pluck('email')
                ->toArray();

            $to = array_merge($to, $extraEmails);
        }

        $to  = array_values(array_unique(array_filter($to, fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL))));
        $cc  = array_values(array_unique(array_filter($cc, fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL))));
        $bcc = array_values(array_unique(array_filter($bcc, fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL))));

        if (empty($to)) {
            Log::warning("No valid 'To' recipients found for Encore-Cloud email template '{$templateKey}'.");
            return false;
        }

        try {
            $subject = Blade::render((string) ($template->subject ?? ''), $replacements);
            $body    = Blade::render((string) ($template->body ?? ''), $replacements);

            Mail::html($body, function ($message) use ($to, $cc, $bcc, $subject) {
                $message->to($to);
                if (!empty($cc)) {
                    $message->cc($cc);
                }
                if (!empty($bcc)) {
                    $message->bcc($bcc);
                }
                $message->subject($subject);
            });

            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send Encore-Cloud email for template '{$templateKey}': " . $e->getMessage());
            return false;
        }
    }

    /**
     * Resolve organization name for an Encore-Cloud order via mysql2.
     */
    protected function resolveOrganizationName(?EcOrder $ecOrder): string
    {
        if (!$ecOrder || empty($ecOrder->organization_id)) {
            return 'N/A';
        }

        try {
            $name = DB::connection('mysql2')
                ->table('organizations')
                ->where('id', $ecOrder->organization_id)
                ->value('organization_name');

            return $name ?: 'N/A';
        } catch (\Throwable $e) {
            return 'N/A';
        }
    }

    /**
     * Notify Encore-Cloud users when a sent inventory order is accepted in Encorecustom_ecomerce.
     */
    public function notifyInventoryOrderAccepted(
        int $ecOrderId,
        $inventoryOrder,
        ?InventoryAddedOrder $inventoryAddedOrder = null,
        ?string $respondedByName = null
    ): bool {
        $ecOrder = EcOrder::find($ecOrderId);
        $inventoryAddedOrder = $inventoryAddedOrder
            ?: InventoryAddedOrder::where('order_id', $ecOrderId)->first();

        $orderNo = (string) ($ecOrder->order_no ?? $ecOrderId);
        $inventoryOrderNo = str_pad((string) ($inventoryOrder->id ?? 0), 4, '0', STR_PAD_LEFT);
        $inventoryTypeId = $inventoryOrder->inventory_type_id ?? $inventoryAddedOrder?->inventory_type_id;
        $inventoryTypeName = $inventoryTypeId
            ? (InventoryType::find($inventoryTypeId)?->name ?? 'N/A')
            : 'N/A';

        $meta = [
            'order_id'  => $ecOrderId,
            'is_urgent' => 0,
        ];

        if ($inventoryAddedOrder && !empty($inventoryAddedOrder->sent_by)) {
            $meta['user_id'] = (int) $inventoryAddedOrder->sent_by;
        }

        $respondedBy = $respondedByName ?: (auth()->user()->name ?? 'Inventory Staff');
        $organizationName = $this->resolveOrganizationName($ecOrder);

        $notified = $this->sendNotification('key_inventory_order_accepted_by_inventory', [
            '{order_no}'           => $orderNo,
            '{ec_order_id}'        => (string) $ecOrderId,
            '{inventory_order_no}' => $inventoryOrderNo,
            '{inventory_type}'     => $inventoryTypeName,
            '{responded_by}'       => $respondedBy,
            '{organization_name}'  => $organizationName,
        ], $meta);

        try {
            $this->sendEmailNotification('key_email_inv_order_accepted', [
                'orderNo'          => $orderNo,
                'ecOrderId'        => (string) $ecOrderId,
                'inventoryOrderNo' => $inventoryOrderNo,
                'inventoryType'    => $inventoryTypeName,
                'respondedBy'      => $respondedBy,
                'organizationName' => $organizationName,
            ], $meta);
        } catch (\Throwable $e) {
            Log::warning('Failed to dispatch Encore-Cloud accepted inventory order email: ' . $e->getMessage());
        }

        return $notified;
    }

    /**
     * Notify Encore-Cloud users when a sent inventory order is rejected in Encorecustom_ecomerce.
     */
    public function notifyInventoryOrderRejected(
        int $ecOrderId,
        ?InventoryAddedOrder $inventoryAddedOrder = null,
        ?string $reason = null,
        ?string $respondedByName = null
    ): bool {
        $ecOrder = EcOrder::find($ecOrderId);
        $inventoryAddedOrder = $inventoryAddedOrder
            ?: InventoryAddedOrder::where('order_id', $ecOrderId)->first();

        $orderNo = (string) ($ecOrder->order_no ?? $ecOrderId);
        $inventoryTypeId = $inventoryAddedOrder?->inventory_type_id;
        $inventoryTypeName = $inventoryTypeId
            ? (InventoryType::find($inventoryTypeId)?->name ?? 'N/A')
            : 'N/A';

        $meta = [
            'order_id'  => $ecOrderId,
            'is_urgent' => 1,
        ];

        if ($inventoryAddedOrder && !empty($inventoryAddedOrder->sent_by)) {
            $meta['user_id'] = (int) $inventoryAddedOrder->sent_by;
        }

        $respondedBy = $respondedByName ?: (auth()->user()->name ?? 'Inventory Staff');
        $reasonText = trim((string) $reason) ?: 'No reason provided';
        $organizationName = $this->resolveOrganizationName($ecOrder);

        $notified = $this->sendNotification('key_inventory_order_rejected_by_inventory', [
            '{order_no}'          => $orderNo,
            '{ec_order_id}'       => (string) $ecOrderId,
            '{inventory_type}'    => $inventoryTypeName,
            '{responded_by}'      => $respondedBy,
            '{reason}'            => $reasonText,
            '{organization_name}' => $organizationName,
        ], $meta);

        try {
            $this->sendEmailNotification('key_email_inv_order_rejected', [
                'orderNo'          => $orderNo,
                'ecOrderId'        => (string) $ecOrderId,
                'inventoryType'    => $inventoryTypeName,
                'respondedBy'      => $respondedBy,
                'reason'           => $reasonText,
                'organizationName' => $organizationName,
            ], $meta);
        } catch (\Throwable $e) {
            Log::warning('Failed to dispatch Encore-Cloud rejected inventory order email: ' . $e->getMessage());
        }

        return $notified;
    }
}
