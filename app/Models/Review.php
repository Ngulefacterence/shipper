<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Pending Approval',
        'approved' => 'Approved & Live',
        'rejected' => 'Hidden / Rejected',
    ];

    protected $fillable = [
        'client_name',
        'client_location',
        'package_type',
        'freight_mode',
        'rating',
        'title',
        'content',
        'status',
        'is_featured',
        'verified_delivery',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_featured' => 'boolean',
            'verified_delivery' => 'boolean',
            'reviewed_at' => 'date',
        ];
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}

