<?php

namespace App\Mail;

use App\Models\OrganizerEventAccess;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScannerAccessIssued extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public OrganizerEventAccess $access,
        public string $activationUrl,
    ) {
        $this->access->load(['organizer', 'event']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Undangan Akses Scanner — '.$this->access->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.scanner-access.issued');
    }

    public function attachments(): array
    {
        return [];
    }
}
