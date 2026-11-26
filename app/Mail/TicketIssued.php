<?php

namespace App\Mail;

use App\Models\Ticket;
use App\Services\QRCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketIssued extends Mailable
{
    use Queueable, SerializesModels;

    public Ticket $ticket;

    public string $rawToken;

    public function __construct(Ticket $ticket, string $rawToken)
    {
        $this->ticket = $ticket;
        $this->rawToken = $rawToken;
        $this->ticket->load(['registration.event', 'registration.participant']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tiket EVENTRA — '.$this->ticket->registration->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.tickets.issued');
    }

    public function attachments(): array
    {
        $verificationUrl = route('tickets.verify', ['token' => $this->rawToken]);
        $qrPng = app(QRCodeService::class)->pngForUrl($verificationUrl, 300);

        $pdfOutput = Pdf::loadView('tickets.pdf', [
            'ticket' => $this->ticket,
            'qrDataUri' => 'data:image/png;base64,'.base64_encode($qrPng),
        ])->output();

        return [
            Attachment::fromData(fn (): string => $qrPng, 'qr-tiket-'.$this->ticket->ticket_code.'.png')
                ->withMime('image/png'),
            Attachment::fromData(fn (): string => $pdfOutput, 'tiket-'.$this->ticket->ticket_code.'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
