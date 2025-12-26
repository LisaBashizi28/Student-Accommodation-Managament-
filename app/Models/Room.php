<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;
    use HasFactory, Auditable;

     // Define which events should be audited (optional)
    protected $auditableEvents = ['created', 'updated', 'deleted'];
    protected $fillable = [
        'floor_id',
        'room_number',
        'room_type',
        'capacity',
        'price_per_month',
        'status',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_month' => 'decimal:2',
    ];

    // Add these attributes to be automatically appended
    protected $appends = [
        'occupied_beds_count',
        'available_beds_count',
        'is_partially_occupied',
        'occupancy_status'
    ];

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class);
    }

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    public function getOccupiedBedsCountAttribute()
    {
        return $this->beds()->where('is_occupied', true)->count();
    }

    public function getAvailableBedsCountAttribute()
    {
        return $this->capacity - $this->occupied_beds_count;
    }

    // Check if room is partially occupied
    public function getIsPartiallyOccupiedAttribute()
    {
        $occupied = $this->occupied_beds_count;
        return $occupied > 0 && $occupied < $this->capacity;
    }

    // Get detailed occupancy status
    public function getOccupancyStatusAttribute()
    {
        $occupied = $this->occupied_beds_count;
        
        if ($occupied === 0) {
            return 'vacant';
        } elseif ($occupied < $this->capacity) {
            return 'partially_occupied';
        } else {
            return 'fully_occupied';
        }
    }

    // Mark room as occupied when ANY bed is taken
    public function updateRoomStatus()
    {
        if ($this->status === 'locked' || $this->status === 'maintenance') {
            return;
        }

        $occupiedCount = $this->occupied_beds_count;

        if ($occupiedCount === 0) {
            $this->update(['status' => 'vacant']);
        } elseif ($occupiedCount > 0) {
            // Room is occupied if ANY bed is taken (not just when full)
            $this->update(['status' => 'occupied']);
        }
    }
}