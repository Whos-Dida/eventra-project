<?php

namespace App\Services;

use App\Models\Checkin;
use App\Models\Event;
use App\Models\OrganizerEventAccess;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CheckinService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function checkIn(User $organizer, Event $event, string $rawToken, string $method = 'qr'): array
    {
        return DB::transaction(function () use ($organizer, $event, $rawToken, $method) {
            $lockedEvent = Event::query()->whereKey($event->id)->lockForUpdate()->first();

            if (! $lockedEvent) {
                return $this->result('invalid', 'Acara tidak ditemukan.');
            }

            $permission = $organizer->hasRole('organizer') || OrganizerEventAccess::query()
                ->where('organizer_id', $organizer->id)
                ->where('event_id', $lockedEvent->id)
                ->whereNull('revoked_at')
                ->whereNotNull('invitation_used_at')
                ->lockForUpdate()
                ->exists();

            if (! $permission) {
                return $this->result('invalid', 'Anda tidak memiliki izin scanner untuk acara ini.');
            }

            $ticketHash = hash('sha256', $rawToken);
            $ticket = Ticket::query()
                ->with(['registration.participant:id,name,email', 'registration.event:id,title'])
                ->where('token_hash', $ticketHash)
                ->lockForUpdate()
                ->first();

            if (! $ticket || $ticket->status !== 'active' || $ticket->revoked_at) {
                $this->logRejected($organizer, $lockedEvent, null, 'invalid', $method);

                return $this->result('invalid', 'Tiket tidak valid atau tidak dikenali.');
            }

            $ticket->loadMissing('registration');

            if (! $ticket->registration || $ticket->registration->event_id !== $lockedEvent->id) {
                $this->logRejected($organizer, $lockedEvent, $ticket, 'cross_event', $method);

                return $this->result('invalid', 'Tiket ini tidak berlaku untuk acara yang dipilih.');
            }

            $existingCheckin = Checkin::query()
                ->where('ticket_id', $ticket->id)
                ->where('event_id', $lockedEvent->id)
                ->lockForUpdate()
                ->first();

            if ($existingCheckin) {
                $this->logRejected($organizer, $lockedEvent, $ticket, 'already_used', $method);

                return $this->result('already_used', 'Peserta sudah check-in sebelumnya.', $ticket);
            }

            $checkin = Checkin::create([
                'ticket_id' => $ticket->id,
                'event_id' => $lockedEvent->id,
                'organizer_id' => $organizer->id,
                'checked_in_at' => now(),
                'method' => $method,
                'result' => 'valid',
            ]);

            return $this->result('valid', 'Check-in berhasil.', $ticket, $checkin);
        });
    }

    public function manualCheckIn(User $organizer, Event $event, string $ticketCode, string $method = 'manual'): array
    {
        $ticket = Ticket::query()
            ->where('ticket_code', strtoupper(trim($ticketCode)))
            ->first();

        if (! $ticket) {
            return $this->result('invalid', 'Kode tiket tidak dikenali.');
        }

        $ticket->loadMissing('registration.participant');

        if ($ticket->status !== 'active' || $ticket->revoked_at) {
            return $this->result('invalid', 'Tiket tidak aktif atau telah dicabut.', $ticket);
        }

        return $this->checkInByTicketId($organizer, $event, $ticket, $method);
    }

    private function checkInByTicketId(User $organizer, Event $event, Ticket $ticket, string $method): array
    {
        $rawTokenPlaceholder = $ticket->token_hash;

        $existingCheckin = Checkin::query()
            ->where('ticket_id', $ticket->id)
            ->where('event_id', $event->id)
            ->exists();

        if ($existingCheckin) {
            $ticket->load(['registration.participant', 'registration.event']);

            return $this->result('already_used', 'Peserta sudah check-in sebelumnya.', $ticket);
        }

        $ticket->load(['registration.participant', 'registration.event']);

        if (! $ticket->registration || $ticket->registration->event_id !== $event->id) {
            return $this->result('invalid', 'Tiket ini tidak berlaku untuk acara yang dipilih.', $ticket);
        }

        $permission = $organizer->hasRole('organizer') || OrganizerEventAccess::query()
            ->where('organizer_id', $organizer->id)
            ->where('event_id', $event->id)
            ->whereNull('revoked_at')
            ->whereNotNull('invitation_used_at')
            ->exists();

        if (! $permission) {
            return $this->result('invalid', 'Anda tidak memiliki izin scanner untuk acara ini.', $ticket);
        }

        $checkin = DB::transaction(function () use ($organizer, $event, $ticket, $method) {
            $lockedTicket = Ticket::query()->whereKey($ticket->id)->lockForUpdate()->firstOrFail();

            $existing = Checkin::query()
                ->where('ticket_id', $lockedTicket->id)
                ->where('event_id', $event->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return null;
            }

            return Checkin::create([
                'ticket_id' => $lockedTicket->id,
                'event_id' => $event->id,
                'organizer_id' => $organizer->id,
                'checked_in_at' => now(),
                'method' => $method,
                'result' => 'valid',
            ]);
        });

        if (! $checkin) {
            return $this->result('already_used', 'Peserta sudah check-in sebelumnya.', $ticket);
        }

        return $this->result('valid', 'Check-in berhasil.', $ticket, $checkin);
    }

    private function logRejected(User $organizer, Event $event, ?Ticket $ticket, string $result, string $method): void
    {
        if (! $ticket) {
            return;
        }

        // Rejected attempts are represented by activity logs at a later phase.
    }

    private function result(string $status, string $message, ?Ticket $ticket = null, ?Checkin $checkin = null): array
    {
        $participant = $ticket?->registration?->participant;

        return [
            'status' => $status,
            'message' => $message,
            'ticket_code' => $ticket?->ticket_code,
            'participant_name' => $participant?->name,
            'event_name' => $ticket?->registration?->event?->title,
            'checked_in_at' => $checkin?->checked_in_at?->toIso8601String(),
        ];
    }
}
