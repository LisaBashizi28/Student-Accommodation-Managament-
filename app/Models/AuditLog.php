<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Arr;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'auditable_type',
        'auditable_id',
        'action',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'url',
        'method',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    protected $appends = [
        'formatted_changes',
        'human_readable_action',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    // Accessors
    public function getFormattedChangesAttribute(): ?array
    {
        if ($this->action === 'created') {
            return $this->formatCreatedChanges();
        }

        if ($this->action === 'updated') {
            return $this->formatUpdatedChanges();
        }

        if ($this->action === 'deleted') {
            return $this->formatDeletedChanges();
        }

        return null;
    }

    public function getHumanReadableActionAttribute(): string
    {
        return match($this->action) {
            'created' => 'Created',
            'updated' => 'Updated',
            'deleted' => 'Deleted',
            'restored' => 'Restored',
            default => ucfirst($this->action),
        };
    }

    // Methods
    public function formatCreatedChanges(): array
    {
        $changes = [];
        $newValues = $this->new_values ?? [];

        foreach ($newValues as $field => $value) {
            $changes[] = [
                'field' => $this->formatFieldName($field),
                'old_value' => null,
                'new_value' => $value,
                'change' => "Set to: {$value}",
            ];
        }

        return $changes;
    }

    public function formatUpdatedChanges(): array
    {
        $changes = [];
        $oldValues = $this->old_values ?? [];
        $newValues = $this->new_values ?? [];

        foreach ($newValues as $field => $newValue) {
            $oldValue = $oldValues[$field] ?? null;
            
            if ($oldValue !== $newValue) {
                $changes[] = [
                    'field' => $this->formatFieldName($field),
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                    'change' => "Changed from '{$oldValue}' to '{$newValue}'",
                ];
            }
        }

        return $changes;
    }

    public function formatDeletedChanges(): array
    {
        $changes = [];
        $oldValues = $this->old_values ?? [];

        foreach ($oldValues as $field => $value) {
            $changes[] = [
                'field' => $this->formatFieldName($field),
                'old_value' => $value,
                'new_value' => null,
                'change' => "Removed: {$value}",
            ];
        }

        return $changes;
    }

    protected function formatFieldName(string $field): string
    {
        return str_replace('_', ' ', ucwords($field, '_'));
    }

    // Scopes
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForModel($query, $model)
    {
        return $query->where('auditable_type', get_class($model))
                     ->where('auditable_id', $model->id);
    }

    public function scopeForType($query, $type)
    {
        return $query->where('auditable_type', $type);
    }

    public function scopeAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
    }

    // Static Methods
    public static function log($model, string $action, $oldValues = null, $newValues = null): self
    {
        // Filter out sensitive data
        $oldValues = self::filterSensitiveData($oldValues);
        $newValues = self::filterSensitiveData($newValues);

        return static::create([
            'user_id' => auth()->id(),
            'auditable_type' => get_class($model),
            'auditable_id' => $model->id,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
        ]);
    }

    protected static function filterSensitiveData(?array $data): ?array
    {
        if (!$data) {
            return $data;
        }

        $excluded = config('audit.excluded_attributes', []);
        
        return Arr::except($data, $excluded);
    }
}