<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Log;

class AuditLogService
{
    /**
     * Log an action to the audit_logs table.
     *
     * @param mixed $model The Eloquent model being audited
     * @param string $action The action identifier (e.g. booking.created)
     * @param string|null $description A human-readable description
     * @param array|null $oldValues Array of old field values
     * @param array|null $newValues Array of new field values
     * @return void
     */
    public function log($model, $action, $description = null, $oldValues = null, $newValues = null)
    {
        try {
            $entityLabel = class_basename($model) . ' #' . $model->id;

            AuditLog::create([
                'user_id' => auth()->id(),
                'branch_id' => $model->branch_id ?? null,
                'auditable_type' => get_class($model),
                'auditable_id' => $model->id,
                'action' => $action,
                'entity_label' => $entityLabel,
                'description' => $description,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Silently fail but log to standard Laravel log so we don't break the user request
            Log::error('Failed to write audit log: ' . $e->getMessage());
        }
    }
}
