<?php

namespace App\Mail;

use App\Models\Driver; // Make sure to import your Driver model
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DlExpiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public Driver $driver; // Public property to hold the driver object

    /**
     * Create a new message instance.
     */
    public function __construct(Driver $driver)
    {
        $this->driver = $driver;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Driving License Expiry Reminder',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.drivers.dl-expiry-notification',
            with: [
                'driverName' => $this->driver->driver_name,
                'expiryDate' => $this->driver->dl_expiry,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
