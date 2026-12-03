<?php
namespace App\Services;

class ActivityLogService
{
    public function log(string $action, ?string $entityType = null, ?int $entityId = null, ?string $description = null, $oldValues = null, $newValues = null, ?int $userId = null): void
    {
        $db = \Config\Database::connect();
        $db->table('activity_logs')->insert([
            'user_id' => $userId ?? (function_exists('auth') && auth()->id() ? auth()->id() : null),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => service('request')->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
