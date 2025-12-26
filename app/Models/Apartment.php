<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'floor_id',
        'apartment_number',
        'bedrooms',
        'bathrooms',
        'square_meters',
        'monthly_rent',
        'deposit_amount',
        'status',
        'description',
        'features',
    ];

    protected $casts = [
        'features' => 'array',
        'monthly_rent' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'square_meters' => 'decimal:2',
    ];

    // Relationships
    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }

    public function tenant()
    {
        return $this->hasOne(Tenant::class);
    }

    public function building()
    {
        return $this->hasOneThrough(Building::class, Floor::class, 'id', 'id', 'floor_id', 'building_id');
    }

    // Scopes
    public function scopeVacant($query)
    {
        return $query->where('status', 'vacant');
    }

    public function scopeOccupied($query)
    {
        return $query->where('status', 'occupied');
    }

    public function scopeInBuilding($query, $buildingId)
    {
        return $query->whereHas('floor', function ($q) use ($buildingId) {
            $q->where('building_id', $buildingId);
        });
    }
}