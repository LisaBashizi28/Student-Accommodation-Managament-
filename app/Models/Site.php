<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'building_type_id',
        'accommodation_type',
        'name',
        'address',
        'city',
        'province',
        'postal_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function buildingType(): BelongsTo
    {
        return $this->belongsTo(BuildingType::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(Block::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Helper Methods
    public function isStudentAccommodation(): bool
    {
        return $this->accommodation_type === 'student';
    }

    public function isResidential(): bool
    {
        return $this->accommodation_type === 'residential';
    }

    // Statistics
    public function getTotalRoomsAttribute(): int
    {
        return Room::whereHas('floor.unit.block', function($query) {
            $query->where('site_id', $this->id);
        })->count();
    }

    public function getTotalApartmentsAttribute(): int
    {
        return Apartment::whereHas('floor.unit.block', function($query) {
            $query->where('site_id', $this->id);
        })->count();
    }

    // Scopes
    public function scopeStudentAccommodation($query)
    {
        return $query->where('accommodation_type', 'student');
    }

    public function scopeResidential($query)
    {
        return $query->where('accommodation_type', 'residential');
    }
}