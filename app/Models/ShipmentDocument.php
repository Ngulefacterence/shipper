<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ShipmentDocument extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'veterinary' => 'Veterinary Health Certificate',
        'vaccination' => 'Vaccination Record',
        'transport' => 'Transportation Paperwork / Permit',
        'customs' => 'Customs & Clearance Document',
        'insurance' => 'Insurance & Protection Policy',
        'other' => 'Supporting Document',
    ];

    protected $fillable = [
        'shipment_id',
        'title',
        'category',
        'file_path',
        'original_name',
        'issued_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
        ];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst(str_replace('_', ' ', $this->category));
    }

    public function getFileUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }
}

