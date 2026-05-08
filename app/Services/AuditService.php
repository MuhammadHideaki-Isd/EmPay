<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Log an auditable action.
     *
     * @param  string  $action  e.g. 'created', 'updated', 'deleted'
     * @param  string  $entityType  Model class or table name
     * @param  int  $entityId
     * @param  array|null  $changes  ['before' => [...], 'after' => [...]]
     */
    public function log(
        string $action,
        string $entityType,
        int $entityId,
        ?array $changes = null
    ): AuditLog {
        return AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'changes' => $changes,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Helper: log a model creation.
     */
    public function logCreated(object $model): AuditLog
    {
        return $this->log('created', class_basename($model), $model->id, [
            'after' => $model->toArray(),
        ]);
    }

    /**
     * Helper: log a model update with before/after diff.
     *
     * @param  array  $original  Attributes before update
     */
    public function logUpdated(object $model, array $original): AuditLog
    {
        $changed = collect($model->toArray())
            ->filter(fn ($value, $key) => isset($original[$key]) && $original[$key] !== $value)
            ->keys()
            ->all();

        $before = array_intersect_key($original, array_flip($changed));
        $after = array_intersect_key($model->toArray(), array_flip($changed));

        return $this->log('updated', class_basename($model), $model->id, [
            'before' => $before,
            'after' => $after,
        ]);
    }

    /**
     * Helper: log a model deletion.
     */
    public function logDeleted(object $model): AuditLog
    {
        return $this->log('deleted', class_basename($model), $model->id, [
            'before' => $model->toArray(),
        ]);
    }
}
