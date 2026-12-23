<?php

namespace App\Mail;

use App\Models\Shipment;
use App\Models\ShipmentUpdate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShipmentStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Shipment $shipment,
        public ?ShipmentUpdate $latestUpdate = null
    ) {
        $this->shipment->loadMissing(['vehicle', 'driver']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address(config('company.email'), config('company.name'))],
            subject: "Shipment Update ({$this->shipment->status_label}): {$this->shipment->tracking_number} — {$this->shipment->item_name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.shipment-status-updated',
            text: 'emails.text.shipment-status-updated',
        );
    }
}
