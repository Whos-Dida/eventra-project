<?php

namespace App\Jobs;

use App\Mail\TicketIssued;
use App\Models\EmailLog;
use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendTicketEmail implements ShouldBeEncrypted, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $ticketId,
        public string $rawToken,
        public int $emailLogId,
    ) {}

    public function handle(): void
    {
        $emailLog = EmailLog::query()->findOrFail($this->emailLogId);
        $ticket = Ticket::query()
            ->with('registration.participant')
            ->findOrFail($this->ticketId);

        $emailLog->update(['status' => 'sending']);

        retry([1000, 5000], function () use ($emailLog, $ticket): void {
            $emailLog->increment('attempts');

            Mail::to($ticket->registration->participant)
                ->send(new TicketIssued($ticket, $this->rawToken));
        });

        $emailLog->update([
            'status' => 'sent',
            'sent_at' => now(),
            'error_message' => null,
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        EmailLog::query()
            ->whereKey($this->emailLogId)
            ->update([
                'status' => 'failed',
                'error_message' => $exception?->getMessage() ?? 'Pengiriman tiket gagal setelah percobaan ulang.',
            ]);

        Log::error('Ticket email delivery failed.', [
            'email_log_id' => $this->emailLogId,
            'ticket_id' => $this->ticketId,
            'exception' => $exception,
        ]);
    }
}
