<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppNotification;

class NotificationController extends CrudController
{
    protected string $model = AppNotification::class;
    protected string $route = 'admin.notifications';
    protected string $title = 'Notification';
    protected string $permission = 'settings.manage';
    protected array $searchFields = ['title', 'message', 'channel', 'recipient'];

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'required' => true],
            ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'required' => true, 'rows' => 3],
            ['name' => 'channel', 'label' => 'Channel', 'type' => 'select', 'required' => true, 'options' => ['in_app' => 'In app', 'email' => 'Email', 'sms' => 'SMS', 'whatsapp' => 'WhatsApp']],
            ['name' => 'recipient', 'label' => 'Recipient'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['pending' => 'Pending', 'sent' => 'Sent', 'failed' => 'Failed']],
        ];
    }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'channel', 'label' => 'Channel', 'format' => 'status'],
            ['key' => 'recipient', 'label' => 'Recipient'],
            ['key' => 'status', 'label' => 'Status', 'format' => 'status'],
            ['key' => 'sent_at', 'label' => 'Sent', 'format' => 'datetime'],
        ];
    }

    protected function rulesFor(?int $id): array
    {
        return [
            'title' => 'required|string|max:150',
            'message' => 'required|string',
            'channel' => 'required|in:in_app,email,sms,whatsapp',
            'recipient' => 'nullable|string|max:150',
            'status' => 'nullable|in:pending,sent,failed',
        ];
    }
}
