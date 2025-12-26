<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PreBilling extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_number',
        'billing_period_start',
        'billing_period_end',
        'status',
        'created_by',
        'confirmed_by',
        'confirmed_at',
        'billed_by',
        'billed_at',
        'notes',
    ];

    protected $casts = [
        'billing_period_start' => 'date',
        'billing_period_end' => 'date',
        'confirmed_at' => 'datetime',
        'billed_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PreBillingItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function biller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'billed_by');
    }

    public function getTotalAmountAttribute()
    {
        return $this->items->sum('amount');
    }

    public static function generateBatchNumber()
    {
        return 'PB-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }
}