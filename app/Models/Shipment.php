<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Shipment extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Pending',
        'picked_up' => 'Picked Up & Processed',
        'in_transit' => 'In Transit',
        'customs_clearance' => 'Hub / Customs Clearance',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'on_hold' => 'On Hold',
    ];

    public const FREIGHT_MODES = [
        'land' => 'Land Freight',
        'air' => 'Air Freight',
        'sea' => 'Sea Freight',
    ];

    public const PACKAGE_CATEGORIES = [
        'Commercial Cargo',
        'Electronics & Equipment',
        'Automotive Parts',
        'Medical & Lab Supplies',
        'Household & Personal Goods',
        'Industrial Machinery',
        'Fine Art & Fragile Items',
        'Live Animal / Pet Transport',
        'General Cargo',
    ];

    public const REFUNDABLE_FEE_STATUSES = [
        'none' => 'No Refundable Fee Required',
        'pending' => 'Pending Payment (100% Refundable Upon Delivery)',
        'paid_refundable' => 'Paid — Guaranteed Refundable Upon Delivery',
        'refunded' => 'Fully Refunded to Client',
    ];

    protected $fillable = [
        'tracking_number',
        'item_name',
        'package_category',
        'description',
        'freight_mode',
        'status',
        'image_path',
        'weight',
        'dimensions',
        'quantity',
        'sender_name',
        'sender_email',
        'sender_phone',
        'origin',
        'recipient_name',
        'recipient_email',
        'recipient_phone',
        'destination',
        'current_location',
        'show_other_locations',
        'dispatch_date',
        'estimated_delivery_date',
        'delivery_label',
        'refundable_fee_amount',
        'refundable_fee_status',
        'refundable_fee_note',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'dispatch_date' => 'date',
            'estimated_delivery_date' => 'date',
            'refundable_fee_amount' => 'decimal:2',
            'quantity' => 'integer',
            'show_other_locations' => 'boolean',
        ];
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ShipmentUpdate::class)->orderByDesc('occurred_at')->orderByDesc('id');
    }

    public static function generateTrackingNumber(): string
    {
        do {
            $code = 'UFS-'.now()->format('Y').'-'.strtoupper(Str::random(3)).random_int(1000, 9999);
        } while (self::where('tracking_number', $code)->exists());

        return $code;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function getFreightModeLabelAttribute(): string
    {
        return self::FREIGHT_MODES[$this->freight_mode] ?? ucfirst($this->freight_mode).' Freight';
    }

    public function getRefundableFeeStatusLabelAttribute(): string
    {
        return self::REFUNDABLE_FEE_STATUSES[$this->refundable_fee_status] ?? 'N/A';
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://', '/'])) {
            return $this->image_path;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function getProgressPercentAttribute(): int
    {
        return match ($this->status) {
            'pending' => 14,
            'picked_up' => 30,
            'in_transit' => 56,
            'customs_clearance' => 72,
            'out_for_delivery' => 88,
            'delivered' => 100,
            'on_hold' => 45,
            default => 20,
        };
    }

    public function getEmailSubjectAttribute(): string
    {
        $suffix = $this->delivery_label
            ? $this->delivery_label
            : ($this->estimated_delivery_date
                ? 'Scheduled Delivery '.$this->estimated_delivery_date->format('M d, Y')
                : 'Shipment Dispatched & Registered');

        return "Shipment Confirmation for {$this->item_name} - {$suffix}";
    }

    public function getFormattedEmailBodyAttribute(): string
    {
        $trackingUrl = route('track-shipment', ['code' => $this->tracking_number]);
        $companyName = config('company.name');
        $phone = config('company.phone');

        return <<<EOT
Subject: {$this->email_subject}

Dear {$this->recipient_name},

Greetings from {$companyName}.

We are pleased to introduce ourselves as an experienced transportation and logistics service provider with over 30 years of industry experience and millions of deliveries completed worldwide across land, air, and sea freight. Our team is committed to providing reliable, professional, and carefully coordinated transportation services for every package entrusted to us.

Your shipment for "{$this->item_name}" ({$this->freight_mode_label}) from {$this->origin} to {$this->destination} has been registered in our official tracking system.

Please kindly find your tracking code and our official website below. Copy the tracking code, click on the link, and track your shipment. Once all information is confirmed correct, please get back to us through email.

Tracking Code: {$this->tracking_number}
Official Tracking Link: {$trackingUrl}
Official Customer Line: {$phone}

Thank you for trusting us with your delivery. Our Customer Support team is available around the clock to assist you every step of the way.

Warm regards,
Customer Support Team
{$companyName}
Original Broker Authority Granted: May 27, 2003 | USDOT Registration: November 19, 2011
EOT;
    }
}
