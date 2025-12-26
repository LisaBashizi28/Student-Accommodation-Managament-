<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Arr;

trait Auditable
{
    /**
     * Boot the auditable trait for the model.
     */
    protected static function bootAuditable(): void
    {
        static::created(function ($model) {
            $model->logAuditEvent('created', null, $model->getAttributes());
        });

        static::updated(function ($model) {
            $oldValues = $model->getOriginal();
            $newValues = $model->getChanges();
            
            if (!empty($newValues)) {
                // Only log the changed values for better readability
                $relevantOldValues = Arr::only($oldValues, array_keys($newValues));
                $model->logAuditEvent('updated', $relevantOldValues, $newValues);
            }
        });

        static::deleted(function ($model) {
            $model->logAuditEvent('deleted', $model->getAttributes(), null);
        });
    }

    /**
     * Log an audit event for the model.
     */
    protected function logAuditEvent(string $action, ?array $oldValues, ?array $newValues): void
    {
        // Skip if no user is authenticated (e.g., console commands)
        if (!auth()->check()) {
            return;
        }

        // Skip if the model has the shouldAudit property set to false
        if (property_exists($this, 'shouldAudit') && $this->shouldAudit === false) {
            return;
        }

        // Check if this model event should be audited (if auditableEvents property exists)
        if (property_exists($this, 'auditableEvents')) {
            if (!in_array($action, $this->auditableEvents)) {
                return;
            }
        }

        // Prepare the data
        $auditData = [
            'user_id' => auth()->id(),
            'auditable_type' => get_class($this),
            'auditable_id' => $this->getKey(),
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip() ?? '127.0.0.1',
            'user_agent' => request()->userAgent() ?? 'Console/Command',
        ];

        // Queue the audit log creation to prevent slowing down requests
        if (config('audit.queue', false)) {
            dispatch(function () use ($auditData) {
                AuditLog::create($auditData);
            })->afterResponse();
        } else {
            AuditLog::create($auditData);
        }
    }

    /**
     * Get all audit logs for this model.
     */
    public function auditLogs()
    {
        return $this->morphMany(AuditLog::class, 'auditable')->latest();
    }

    /**
     * Get recent audit logs with a limit.
     */
    public function recentAuditLogs(int $limit = 10)
    {
        return $this->auditLogs()->limit($limit)->get();
    }

    /**
     * Get the user who created this record.
     */
    public function createdBy()
    {
        return $this->auditLogs()
            ->where('action', 'created')
            ->with('user')
            ->first()
            ->user ?? null;
    }

    /**
     * Get the last user who updated this record.
     */
    public function updatedBy()
    {
        return $this->auditLogs()
            ->where('action', 'updated')
            ->with('user')
            ->first()
            ->user ?? null;
    }

    /**
     * Get the audit trail summary.
     */
    public function getAuditTrailAttribute()
    {
        return $this->auditLogs()->with('user')->get()->map(function ($log) {
            return [
                'action' => $log->action,
                'user' => $log->user ? $log->user->name : 'System',
                'timestamp' => $log->created_at->format('Y-m-d H:i:s'),
                'changes' => $log->formatChanges(),
            ];
        });
    }

    /**
     * Scope to get models with audit logs.
     */
    public function scopeWithAuditLogs($query)
    {
        return $query->whereHas('auditLogs');
    }

    /**
     * Scope to get models audited by a specific user.
     */
    public function scopeAuditedBy($query, $userId)
    {
        return $query->whereHas('auditLogs', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    /**
     * Scope to get models audited within a date range.
     */
    public function scopeAuditedBetween($query, $startDate, $endDate = null)
    {
        $endDate = $endDate ?? now();
        
        return $query->whereHas('auditLogs', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate, $endDate]);
        });
    }
}