<?php

namespace App\Mail;

use App\Models\Shipment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShipmentCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Shipment $shipment) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address(config('company.email'), config('company.name'))],
            subject: $this->shipment->email_subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.shipment-created',
            text: 'emails.text.shipment-created',
        );
    }
}
