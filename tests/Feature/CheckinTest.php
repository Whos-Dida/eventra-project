<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\OrganizerEventAccess;
use App\Models\Registration;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use App\Services\CheckinService;

function checkinUser(string $role): User
{
    $roleModel = Role::query()->firstOrCreate(['slug' => $role], ['name' => ucfirst($role)]);
    $user = User::factory()->create();
    $user->roles()->attach($roleModel);

    return $user;
}

function checkinEvent(User $organizer): Event
{
    $category = Category::factory()->create(['is_active' => true]);

    return Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'is_published' => true,
    ]);
}

function grantCheckinAccess(User $organizer, Event $event): void
{
    OrganizerEventAccess::factory()->create([
        'organizer_id' => $organizer->id,
        'event_id' => $event->id,
        'granted_by' => User::factory()->create()->id,
        'invitation_token_hash' => null,
        'invitation_expires_at' => now()->addDay(),
        'invitation_used_at' => now(),
        'revoked_at' => null,
    ]);
}

function validCheckinTicket(Event $event): array
{
    $participant = checkinUser('participant');
    $registration = Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'confirmed',
    ]);

    $rawToken = str_repeat('a', 64);
    $ticket = Ticket::factory()->create([
        'registration_id' => $registration->id,
        'token_hash' => hash('sha256', $rawToken),
        'status' => 'active',
    ]);

    return [$ticket, $rawToken];
}

it('records a valid check-in for an authorized organizer', function () {
    $organizer = checkinUser('organizer');
    $event = checkinEvent($organizer);
    grantCheckinAccess($organizer, $event);
    [$ticket, $rawToken] = validCheckinTicket($event);

    $result = app(CheckinService::class)->checkIn($organizer, $event, $rawToken);

    expect($result['status'])->toBe('valid')
        ->and($result['ticket_code'])->toBe($ticket->ticket_code);
    $this->assertDatabaseHas('checkins', [
        'ticket_id' => $ticket->id,
        'event_id' => $event->id,
        'organizer_id' => $organizer->id,
        'result' => 'valid',
    ]);
});

it('rejects a ticket that is already checked in', function () {
    $organizer = checkinUser('organizer');
    $event = checkinEvent($organizer);
    grantCheckinAccess($organizer, $event);
    [$ticket, $rawToken] = validCheckinTicket($event);

    app(CheckinService::class)->checkIn($organizer, $event, $rawToken);
    $result = app(CheckinService::class)->checkIn($organizer, $event, $rawToken);

    expect($result['status'])->toBe('already_used');
});

it('rejects a ticket for a cross-event scan', function () {
    $organizer = checkinUser('organizer');
    $event = checkinEvent($organizer);
    $otherEvent = checkinEvent($organizer);
    grantCheckinAccess($organizer, $event);
    grantCheckinAccess($organizer, $otherEvent);
    [, $rawToken] = validCheckinTicket($event);

    $result = app(CheckinService::class)->checkIn($organizer, $otherEvent, $rawToken);

    expect($result['status'])->toBe('invalid')
        ->and($result['message'])->toContain('tidak berlaku');
});

it('rejects an invalid ticket token', function () {
    $organizer = checkinUser('organizer');
    $event = checkinEvent($organizer);
    grantCheckinAccess($organizer, $event);

    $result = app(CheckinService::class)->checkIn($organizer, $event, str_repeat('z', 64));

    expect($result['status'])->toBe('invalid');
});

it('rejects scanning when the organizer has no active permission', function () {
    $organizer = checkinUser('organizer');
    $event = checkinEvent($organizer);
    [, $rawToken] = validCheckinTicket($event);

    $result = app(CheckinService::class)->checkIn($organizer, $event, $rawToken);

    expect($result['status'])->toBe('invalid')
        ->and($result['message'])->toContain('tidak memiliki izin');
});
