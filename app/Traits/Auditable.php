<?php

namespace App\Traits;

use App\Models\AuditLog;

/**
 * Trait Auditable
 * Automatically logs create, update, and delete actions on models
 */
trait Auditable
{
    /**
     * Boot the auditable trait for a model.
     */
    public static function bootAuditable(): void
    {
        // Log model creation
        static::created(function ($model) {
            AuditLog::log(
                AuditLog::ACTION_CREATE,
                auth()->id(),
                get_class($model),
                $model->id,
                null,
                $model->getAttributes()
            );
        });

        // Log model updates
        static::updated(function ($model) {
            $changes = $model->getChanges();
            
            // Don't log if only timestamps changed
            unset($changes['updated_at'], $changes['created_at']);
            
            if (!empty($changes)) {
                AuditLog::log(
                    AuditLog::ACTION_UPDATE,
                    auth()->id(),
                    get_class($model),
                    $model->id,
                    $model->getOriginal(),
                    $changes
                );
            }
        });

        // Log model deletion
        static::deleted(function ($model) {
            AuditLog::log(
                AuditLog::ACTION_DELETE,
                auth()->id(),
                get_class($model),
                $model->id,
                $model->getAttributes(),
                null
            );
        });
    }

    /**
     * Get audit logs for this model.
     */
    public function auditLogs()
    {
        return AuditLog::where('model_type', get_class($this))
            ->where('model_id', $this->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
