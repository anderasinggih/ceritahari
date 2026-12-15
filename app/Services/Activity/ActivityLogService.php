<?php

namespace App\Services\Activity;

use App\Models\ActivityLog;

class ActivityLogService
{
    public function record(
        ?int $actorUserId,
        string $module,
        string $action,
        ?string $entityType,
        ?string $entityId,
        string $summary,
        ?array $changes = null,
    ): ActivityLog {
        return ActivityLog::query()->create([
            'actor_user_id' => $actorUserId,
            'module' => $module,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'summary' => $summary,
            'changes_json' => $changes,
            'created_at' => now(),
        ]);
    }
}
