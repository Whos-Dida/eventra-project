<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function issue(Registration $registration): array
    {
        return DB::transaction(function () use ($registration) {
            $registration = Registration::query()
                ->whereKey($registration->id)
                ->with(['participant:id,name,email', 'event:id,title,location,starts_at,ends_at,slug'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'confirmed') {
                throw new \RuntimeException('Ticket hanya dapat dibuat untuk pendaftaran yang dikonfirmasi.');
            }

            $existing = Ticket::query()
                ->where('registration_id', $registration->id)
                ->lockForUpdate()
                ->first();

            $rawToken = rtrim(Str::random(64), '=');
            $ticketCode = 'EVT-'.strtoupper(Str::random(12));

            if ($existing) {
                if ($existing->status !== 'revoked' || ! $existing->revoked_at) {
                    throw new \RuntimeException('Ticket sudah pernah diterbitkan untuk pendaftaran ini.');
                }

                $existing->update([
                    'ticket_code' => $ticketCode,
                    'token_hash' => hash('sha256', $rawToken),
                    'status' => 'active',
                    'issued_at' => now(),
                    'revoked_at' => null,
                ]);

                return [$existing->fresh(), $rawToken];
            }

            $ticket = Ticket::create([
                'registration_id' => $registration->id,
                'ticket_code' => $ticketCode,
                'token_hash' => hash('sha256', $rawToken),
                'status' => 'active',
                'issued_at' => now(),
            ]);

            return [$ticket, $rawToken];
        });
    }

    public function revoke(Ticket $ticket): void
    {
        $ticket->update([
            'status' => 'revoked',
            'revoked_at' => now(),
        ]);
    }
}
