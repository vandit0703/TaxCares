<?php

namespace App\Services;

use App\Models\AdminActivityLogModel;

class AdminActivityLogger
{
    public function log(string $action, string $module, string $description, ?string $entityType = null, ?int $entityId = null, array $metadata = []): void
    {
        $request = service('request');
        $model = new AdminActivityLogModel();

        $model->insert([
            'admin_user_id' => session()->get('admin_user_id') ?: null,
            'action' => $action,
            'module' => $module,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => mb_substr((string) $request->getUserAgent(), 0, 255),
            'metadata' => $metadata === [] ? null : json_encode($metadata, JSON_UNESCAPED_SLASHES),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}