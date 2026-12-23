<?php

namespace App\Mail;

use App\Models\Shipment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DeliveryConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Shipment $shipment)
    {
        $this->shipment->loadMissing(['vehicle', 'driver']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address(config('company.email'), config('company.name'))],
            subject: "Delivery Confirmed: {$this->shipment->tracking_number} — {$this->shipment->item_name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.delivery-confirmed',
            text: 'emails.text.delivery-confirmed',
        );
    }
}
