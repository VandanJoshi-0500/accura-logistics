<?php

namespace App\Mail;

use App\Models\Fleet; // Import your Fleet model
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class FleetDocumentExpiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public Fleet $fleet;
    public string $documentName;
    public Carbon $expiryDate;
    public int $daysLeft;

    /**
     * Create a new message instance.
     */
    public function __construct(Fleet $fleet, string $documentName, Carbon $expiryDate, int $daysLeft)
    {
        $this->fleet = $fleet;
        $this->documentName = $documentName;
        $this->expiryDate = $expiryDate;
        $this->daysLeft = $daysLeft;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Fleet Document Expiry Reminder: {$this->fleet->vehicle_no}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.fleets.document-expiry-notification',
            with: [
                'vehicleNo' => $this->fleet->vehicle_no,
                'documentName' => $this->documentName,
                'expiryDateFormatted' => $this->expiryDate->format('d F, Y'),
                'daysLeft' => $this->daysLeft,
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
