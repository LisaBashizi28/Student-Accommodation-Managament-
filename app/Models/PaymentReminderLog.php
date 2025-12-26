<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentReminderLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_reminder_id',
        'tenant_id',
        'status',
        'channel',
        'error_message',
    ];

    public function paymentReminder(): BelongsTo
    {
        return $this->belongsTo(PaymentReminder::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}