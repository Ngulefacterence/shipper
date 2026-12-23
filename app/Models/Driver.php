<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Driver extends Model
{
    use HasFactory;

    public const STATUSES = [
        'available' => 'Available',
        'on_duty' => 'On Active Route',
        'off_duty' => 'Off Duty',
    ];

    protected $fillable = [
        'name',
        'phone',
        'email',
        'photo_path',
        'license_number',
        'certification',
        'years_experience',
        'rating',
        'status',
        'bio',
    ];

    protected function casts(): array
    {
        return [
            'years_experience' => 'integer',
            'rating' => 'decimal:1',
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

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', $this->name))
            ->filter()
            ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
            ->take(2)
            ->implode('');
    }
}

