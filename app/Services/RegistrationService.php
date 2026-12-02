<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function register(User $participant, Event $event): Registration
    {
        return DB::transaction(function () use ($participant, $event) {
            $lockedEvent = Event::query()
                ->whereKey($event->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedEvent->is_published) {
                throw ValidationException::withMessages([
                    'event' => 'Acara ini belum dipublikasikan.',
                ]);
            }

            $now = now();

            if ($now->lt($lockedEvent->registration_opens_at)) {
                throw ValidationException::withMessages([
                    'event' => 'Pendaftaran untuk acara ini belum dibuka.',
                ]);
            }

            if ($now->gt($lockedEvent->registration_closes_at)) {
                throw ValidationException::withMessages([
                    'event' => 'Pendaftaran untuk acara ini telah ditutup.',
                ]);
            }

            $existing = Registration::query()
                ->where('event_id', $lockedEvent->id)
                ->where('participant_id', $participant->id)
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->status !== 'cancelled') {
                throw ValidationException::withMessages([
                    'event' => 'Anda sudah terdaftar pada acara ini.',
                ]);
            }

            $confirmedCount = Registration::query()
                ->where('event_id', $lockedEvent->id)
                ->where('status', 'confirmed')
                ->lockForUpdate()
                ->count();

            $status = $confirmedCount < $lockedEvent->capacity
                ? 'confirmed'
                : 'waitlisted';

            if ($existing) {
                $existing->update([
                    'status' => $status,
                    'registered_at' => $now,
                    'cancelled_at' => null,
                ]);

                return $existing;
            }

            try {
                return Registration::create([
                    'event_id' => $lockedEvent->id,
                    'participant_id' => $participant->id,
                    'status' => $status,
                    'registered_at' => $now,
                ]);
            } catch (UniqueConstraintViolationException) {
                throw ValidationException::withMessages([
                    'event' => 'Anda sudah terdaftar pada acara ini.',
                ]);
            }
        });
    }

    public function cancel(User $participant, Registration $registration): Registration
    {
        return DB::transaction(function () use ($participant, $registration) {
            $lockedRegistration = Registration::query()
                ->whereKey($registration->id)
                ->where('participant_id', $participant->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRegistration->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'registration' => 'Pendaftaran ini sudah dibatalkan.',
                ]);
            }

            $lockedRegistration->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            $event = Event::query()
                ->whereKey($lockedRegistration->event_id)
                ->lockForUpdate()
                ->firstOrFail();

            $confirmedCount = Registration::query()
                ->where('event_id', $event->id)
                ->where('status', 'confirmed')
                ->count();

            if ($confirmedCount < $event->capacity) {
                $waiting = Registration::query()
                    ->where('event_id', $event->id)
                    ->where('status', 'waitlisted')
                    ->orderBy('registered_at')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                if ($waiting) {
                    $waiting->update(['status' => 'confirmed']);
                }
            }

            $ticket = $lockedRegistration->ticket()->lockForUpdate()->first();

            if ($ticket) {
                $ticket->update([
                    'status' => 'revoked',
                    'revoked_at' => now(),
                ]);
            }

            return $lockedRegistration;
        });
    }
}
