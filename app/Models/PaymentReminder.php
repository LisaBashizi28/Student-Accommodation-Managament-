<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'reminder_date',
        'total_recipients',
        'sent_count',
        'failed_count',
        'status',
        'sent_by',
        'message_template',
    ];

    protected $casts = [
        'reminder_date' => 'date',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PaymentReminderLog::class);
    }

    public static function generateBatchId()
    {
        return 'PR-' . date('Ymd-His');
    }
}