<?php

namespace App\Services;

use App\Models\Event;
use App\Models\OrganizerEventAccess;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ScannerAccessService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function invite(User $administrator, User $organizer, Event $event, int $expiresInHours = 24): array
    {
        return DB::transaction(function () use ($administrator, $organizer, $event, $expiresInHours) {
            $access = OrganizerEventAccess::query()
                ->where('organizer_id', $organizer->id)
                ->where('event_id', $event->id)
                ->lockForUpdate()
                ->first();

            $rawToken = Str::random(64);

            $values = [
                'organizer_id' => $organizer->id,
                'event_id' => $event->id,
                'granted_by' => $administrator->id,
                'invitation_token_hash' => hash('sha256', $rawToken),
                'invitation_expires_at' => now()->addHours($expiresInHours),
                'invitation_used_at' => null,
                'revoked_at' => null,
            ];

            if ($access) {
                $access->update($values);
            } else {
                $access = OrganizerEventAccess::create($values);
            }

            return [$access, $rawToken];
        });
    }

    public function grantDirectly(User $administrator, User $organizer, Event $event): OrganizerEventAccess
    {
        return DB::transaction(function () use ($administrator, $organizer, $event) {
            $access = OrganizerEventAccess::query()
                ->where('organizer_id', $organizer->id)
                ->where('event_id', $event->id)
                ->lockForUpdate()
                ->first();

            $values = [
                'organizer_id' => $organizer->id,
                'event_id' => $event->id,
                'granted_by' => $administrator->id,
                'invitation_token_hash' => null,
                'invitation_expires_at' => null,
                'invitation_used_at' => now(),
                'revoked_at' => null,
            ];

            if ($access) {
                $access->update($values);
            } else {
                $access = OrganizerEventAccess::create($values);
            }

            return $access;
        });
    }

    public function activate(User $organizer, string $rawToken): OrganizerEventAccess
    {
        $tokenHash = hash('sha256', $rawToken);

        return DB::transaction(function () use ($organizer, $tokenHash) {
            $access = OrganizerEventAccess::query()
                ->where('invitation_token_hash', $tokenHash)
                ->lockForUpdate()
                ->first();

            if (! $access) {
                throw ValidationException::withMessages(['token' => 'Undangan akses scanner tidak valid.']);
            }

            if ($access->organizer_id !== $organizer->id) {
                throw ValidationException::withMessages(['token' => 'Undangan ini tidak ditujukan untuk akun Anda.']);
            }

            if ($access->revoked_at) {
                throw ValidationException::withMessages(['token' => 'Undangan akses scanner telah dicabut.']);
            }

            if ($access->invitation_used_at) {
                throw ValidationException::withMessages(['token' => 'Undangan ini sudah digunakan.']);
            }

            if (! $access->invitation_expires_at || $access->invitation_expires_at->isPast()) {
                throw ValidationException::withMessages(['token' => 'Undangan akses scanner telah kedaluwarsa.']);
            }

            $access->update([
                'invitation_used_at' => now(),
                'invitation_token_hash' => null,
            ]);

            return $access;
        });
    }

    public function revoke(OrganizerEventAccess $access): void
    {
        $access->update([
            'revoked_at' => now(),
            'invitation_token_hash' => null,
        ]);
    }

    public function isGranted(User $organizer, Event $event): bool
    {
        return OrganizerEventAccess::query()
            ->where('organizer_id', $organizer->id)
            ->where('event_id', $event->id)
            ->whereNull('revoked_at')
            ->whereNotNull('invitation_used_at')
            ->exists();
    }
}
