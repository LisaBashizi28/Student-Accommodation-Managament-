<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'bed_id',
        'apartment_id', 
        'tenant_type',
        'full_name',
        'email',
        'phone',
        'student_number',
        'id_number',
        'funder',
        'merchant_name',
        'lease_start',
        'lease_end',
        'registration_fee',
        'monthly_rent',
        'bank_statement_path',
        'contract_path',
        'status',
        'is_pre_billed',
        'has_invoice',
        'pre_billed_at',
        'pre_billed_by',
        'pre_billing_notes',
        'invoiced_at',
        'invoiced_by',
        'institution',
        'course',
        'year_of_study',
        'bursary_name',
    ];

    protected $casts = [
        'lease_start' => 'date',
        'lease_end' => 'date',
        'registration_fee' => 'decimal:2',
        'monthly_rent' => 'decimal:2',
        'is_pre_billed' => 'boolean',
        'has_invoice' => 'boolean',
        'pre_billed_at' => 'datetime',
        'invoiced_at' => 'datetime',
    ];

    protected $appends = [
        'is_student',
        'is_residential',
        'accommodation_type',
        'accommodation_details',
    ];

    // Relationships
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Billing Methods
    public function markAsPreBilled($notes = null)
    {
        if ($this->is_pre_billed) {
            return false; // Already pre-billed
        }
        
        $this->update([
            'is_pre_billed' => true,
            'pre_billed_at' => now(),
            'pre_billed_by' => auth()->id(),
            'pre_billing_notes' => $notes,
        ]);
        
        // Record in billing history
        PreBillingHistory::create([
            'tenant_id' => $this->id,
            'performed_by' => auth()->id(),
            'action' => 'pre-billed',
            'amount' => $this->monthly_rent,
            'notes' => $notes,
        ]);
        
        return true;
    }

    public function removePreBilling($reason = null)
    {
        if (!$this->is_pre_billed) {
            return false; // Not pre-billed
        }
        
        $this->update([
            'is_pre_billed' => false,
            'pre_billed_at' => null,
            'pre_billed_by' => null,
            'pre_billing_notes' => null,
        ]);
        
        // Record in billing history
        PreBillingHistory::create([
            'tenant_id' => $this->id,
            'performed_by' => auth()->id(),
            'action' => 'pre-billing_removed',
            'amount' => $this->monthly_rent,
            'notes' => "Pre-billing removed. Reason: " . $reason,
        ]);
        
        return true;
    }

    public function markAsBilled()
    {
        $this->update([
            'has_invoice' => true,
            'invoiced_at' => now(),
            'invoiced_by' => auth()->id(),
        ]);
        
        // Record in billing history
        PreBillingHistory::create([
            'tenant_id' => $this->id,
            'performed_by' => auth()->id(),
            'action' => 'invoice_generated',
            'amount' => $this->monthly_rent,
            'notes' => 'Invoice generated for ' . now()->format('F Y'),
        ]);
    }

    // Relationships for billing
    public function preBilledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pre_billed_by');
    }

    public function invoicedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invoiced_by');
    }

    public function preBillingHistory(): HasMany
    {
        return $this->hasMany(PreBillingHistory::class);
    }

    // Accessors
    public function getIsStudentAttribute(): bool
    {
        return in_array($this->tenant_type, ['cash_student', 'nsfas']);
    }

    public function getIsResidentialAttribute(): bool
    {
        return $this->tenant_type === 'residential';
    }

    public function getAccommodationTypeAttribute(): string
    {
        if ($this->room_id) return 'student';
        if ($this->apartment_id) return 'residential';
        return 'unknown';
    }

    public function getAccommodationDetailsAttribute(): ?array
    {
        if ($this->room_id && $this->room) {
            return [
                'type' => 'room',
                'number' => $this->room->room_number,
                'floor' => $this->room->floor->floor_number ?? null,
                'block' => $this->room->floor->unit->block->block_name ?? null,
                'site' => $this->room->floor->unit->block->site->name ?? null,
            ];
        }
        
        if ($this->apartment_id && $this->apartment) {
            return [
                'type' => 'apartment',
                'number' => $this->apartment->apartment_number,
                'floor' => $this->apartment->floor->floor_number ?? null,
                'block' => $this->apartment->floor->unit->block->block_name ?? null,
                'site' => $this->apartment->floor->unit->block->site->name ?? null,
            ];
        }
        
        return null;
    }

    // Scopes
    public function scopeStudents($query)
    {
        return $query->whereIn('tenant_type', ['cash_student', 'nsfas']);
    }

    public function scopeResidential($query)
    {
        return $query->where('tenant_type', 'residential');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCashStudents($query)
    {
        return $query->where('tenant_type', 'cash_student');
    }

    public function scopeNsfas($query)
    {
        return $query->where('tenant_type', 'nsfas');
    }

    public function scopeReadyForPreBilling($query)
    {
        return $query->where('status', 'active')
                     ->where('monthly_rent', '>', 0)
                     ->where('is_pre_billed', false);
    }

    public function scopePreBilled($query)
    {
        return $query->where('is_pre_billed', true);
    }

    public function scopeNotPreBilled($query)
    {
        return $query->where('is_pre_billed', false);
    }

    public function scopePreBilledPendingInvoice($query)
    {
        return $query->where('is_pre_billed', true)
                     ->where('has_invoice', false);
    }

    public function scopeHasInvoice($query)
    {
        return $query->where('has_invoice', true);
    }

    public function scopeNoInvoice($query)
    {
        return $query->where('has_invoice', false);
    }

    // Boot Method
    protected static function booted()
    {
        static::created(function ($tenant) {
            if ($tenant->bed_id) {
                $tenant->bed->update(['is_occupied' => true]);
                if ($tenant->room) {
                    $tenant->room->updateRoomStatus();
                }
            }
        });

        static::deleting(function ($tenant) {
            if ($tenant->bed_id) {
                $tenant->bed->update(['is_occupied' => false]);
                if ($tenant->room) {
                    $tenant->room->updateRoomStatus();
                }
            }
        });

        static::updated(function ($tenant) {
            if ($tenant->bed_id && $tenant->wasChanged('bed_id')) {
                // Handle bed changes if needed
            }
        });
    }
}