<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Vehicle extends Model
{
    use HasFactory;

    public const STATUSES = [
        'available' => 'Available',
        'in_transit' => 'In Transit / Assigned',
        'maintenance' => 'Maintenance',
    ];

    public const TYPES = [
        'Pet Transportation Van',
        'Climate-Controlled Cargo Van',
        'Pet Transport Interior Unit',
        'Heavy Freight Box Truck',
        'Air Cargo Transfer Shuttle',
        'Intermodal Refrigerated Carrier',
    ];

    protected $fillable = [
        'name',
        'fleet_number',
        'vehicle_type',
        'make',
        'model',
        'year',
        'registration_number',
        'photo_path',
        'weight_capacity',
        'load_volume',
        'space_utilization',
        'temperature_control',
        'gps_tracker_id',
        'rating',
        'status',
        'specifications',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'space_utilization' => 'integer',
            'rating' => 'decimal:1',
            'is_featured' => 'boolean',
        ];
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        if (Str::startsWith($this->photo_path, ['http://', 'https://', '/'])) {
            return $this->photo_path;
        }

        return Storage::disk('public')->url($this->photo_path);
    }

    public function getDisplayTitleAttribute(): string
    {
        $parts = array_filter([$this->make, $this->model]);

        return $parts ? implode(' ', $parts) : $this->vehicle_type;
    }
}

