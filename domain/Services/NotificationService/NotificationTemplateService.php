<?php

namespace domain\Services\NotificationService;

use App\Models\NotificationTemplate;
use App\Models\NotificationTemplateUser;
use Spatie\Permission\Models\Role;

class NotificationTemplateService
{
    protected NotificationTemplate $notificationTemplate;
    protected NotificationTemplateUser $notificationTemplateUser;

    public function __construct()
    {
        $this->notificationTemplate = new NotificationTemplate();
        $this->notificationTemplateUser = new NotificationTemplateUser();
    }

    public function getAllTemplates()
    {
        return $this->notificationTemplate
            ->withCount('users')
            ->orderByDesc('id')
            ->get();
    }

    public function getTemplateById($id)
    {
        return $this->notificationTemplate->find($id);
    }

    public function getTemplateByKey(string $templateKey)
    {
        return $this->notificationTemplate
            ->with(['users' => function ($query) {
                $query->where('is_active', 1)->where('is_customer', 0);
            }])
            ->where('template_key', $templateKey)
            ->first();
    }

    public function storeTemplate(array $data): NotificationTemplate
    {
        $template = $this->notificationTemplate->create([
            'name'                   => $data['name'],
            'template_key'           => $data['template_key'],
            'function_name'          => $data['function_name'],
            'controller'             => $data['controller'],
            'title'                  => $data['title'],
            'modal_title'            => $data['modal_title'] ?? null,
            'notification_body'      => $data['notification_body'] ?? null,
            'modal_footer'           => $data['modal_footer'] ?? null,
            'confirm_route'          => $data['confirm_route'] ?? null,
            'reject_route'           => $data['reject_route'] ?? null,
            'description'            => $data['description'] ?? null,
            'is_active'              => isset($data['is_active']) ? (int) $data['is_active'] : 1,
            'notify_inventory_users' => isset($data['notify_inventory_users']) ? (int) $data['notify_inventory_users'] : 0,
            'notify_order_user'      => isset($data['notify_order_user']) ? (int) $data['notify_order_user'] : 0,
        ]);

        if (!empty($data['users']) && is_array($data['users'])) {
            $template->users()->sync(array_unique(array_filter(array_map('intval', $data['users']))));
        }

        return $template;
    }

    public function updateTemplate(array $data, $id): ?NotificationTemplate
    {
        $template = $this->getTemplateById($id);
        if (!$template) {
            return null;
        }

        $updateData = [
            'name'              => $data['name'] ?? $template->name,
            'template_key'      => $data['template_key'] ?? $template->template_key,
            'function_name'     => $data['function_name'] ?? $template->function_name,
            'controller'        => $data['controller'] ?? $template->controller,
            'title'             => $data['title'] ?? $template->title,
            'modal_title'       => array_key_exists('modal_title', $data) ? $data['modal_title'] : $template->modal_title,
            'notification_body' => array_key_exists('notification_body', $data) ? $data['notification_body'] : $template->notification_body,
            'modal_footer'      => array_key_exists('modal_footer', $data) ? $data['modal_footer'] : $template->modal_footer,
            'confirm_route'     => array_key_exists('confirm_route', $data) ? $data['confirm_route'] : $template->confirm_route,
            'reject_route'      => array_key_exists('reject_route', $data) ? $data['reject_route'] : $template->reject_route,
            'description'       => array_key_exists('description', $data) ? $data['description'] : $template->description,
            'is_active'         => isset($data['is_active']) ? (int) $data['is_active'] : $template->is_active,
        ];

        $template->update($updateData);

        if (isset($data['users']) && is_array($data['users'])) {
            $template->users()->sync(array_unique(array_filter(array_map('intval', $data['users']))));
        }

        return $template->fresh();
    }

    public function destroyTemplate($id): bool
    {
        $template = $this->getTemplateById($id);
        if (!$template) {
            return false;
        }

        $template->delete();
        return true;
    }

    public function changeStatus($id, int $status): ?NotificationTemplate
    {
        $template = $this->getTemplateById($id);
        if (!$template) {
            return null;
        }

        $template->is_active = $status ? 1 : 0;
        $template->save();

        return $template;
    }

    public function getTemplateUsersWithRoles($id): array
    {
        $template = $this->notificationTemplate->findOrFail($id);

        $roles = Role::with([
            'users' => function ($query) {
                $query->where('is_active', 1)
                    ->where('is_customer', 0)
                    ->orderBy('name');
            },
        ])
            ->where('name', '!=', 'customer')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $selectedUsers = $this->notificationTemplateUser
            ->where('notification_template_id', $id)
            ->pluck('user_id')
            ->map(fn ($userId) => (string) $userId)
            ->values()
            ->toArray();

        return [
            'groups'        => $roles,
            'selectedUsers' => $selectedUsers,
            'template_id'   => (int) $id,
            'template'      => $template,
        ];
    }

    public function syncTemplateUsers($templateId, array $userIds, array $options = []): NotificationTemplate
    {
        $template = $this->notificationTemplate->findOrFail($templateId);

        $template->notify_inventory_users = !empty($options['notify_inventory_users']) ? 1 : 0;
        $template->notify_order_user = !empty($options['notify_order_user']) ? 1 : 0;
        $template->save();

        $uniqueUserIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        $template->users()->sync($uniqueUserIds);

        return $template;
    }
}
