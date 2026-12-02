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

function validCheckinTicket(Event $event, string $rawToken = ''): array
{
    $participant = checkinUser('participant');
    $registration = Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'confirmed',
    ]);

    $rawToken = $rawToken !== '' ? $rawToken : str_repeat('a', 64);
    $ticket = Ticket::factory()->create([
        'registration_id' => $registration->id,
        'token_hash' => hash('sha256', $rawToken),
        'status' => 'active',
    ]);

    return [$ticket, $rawToken];
}

it('records a valid check-in for an authorized organizer', function () {
    $administrator = checkinUser('administrator');
    $event = checkinEvent(checkinUser('organizer'));
    grantCheckinAccess($administrator, $event);
    [$ticket, $rawToken] = validCheckinTicket($event);

    $result = app(CheckinService::class)->checkIn($administrator, $event, $rawToken);

    expect($result['status'])->toBe('valid')
        ->and($result['ticket_code'])->toBe($ticket->ticket_code);
    $this->assertDatabaseHas('checkins', [
        'ticket_id' => $ticket->id,
        'event_id' => $event->id,
        'organizer_id' => $administrator->id,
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

it('lists events and scans tickets on an event-specific check-in page', function () {
    $organizer = checkinUser('organizer');
    $eventOwner = checkinUser('organizer');
    $firstEvent = checkinEvent($eventOwner);
    $secondEvent = checkinEvent($eventOwner);
    [$secondTicket, $rawToken] = validCheckinTicket($secondEvent, str_repeat('b', 64));
    [$manualTicket] = validCheckinTicket($firstEvent, str_repeat('c', 64));

    $this->actingAs($organizer)
        ->get('/organizer/scanner')
        ->assertOk()
        ->assertSeeText($firstEvent->title)
        ->assertSeeText($secondEvent->title)
        ->assertSee(route('organizer.scanner.events.show', $firstEvent), false)
        ->assertDontSee('name="event_id"', false);

    $this->actingAs($organizer)
        ->get(route('organizer.scanner.events.show', $secondEvent))
        ->assertOk()
        ->assertSeeText('Check-in: '.$secondEvent->title)
        ->assertDontSee('Pilih acara', false);

    $this->actingAs($organizer)
        ->postJson(route('organizer.scanner.scan', $secondEvent), [
            'token' => $rawToken,
        ])
        ->assertOk()
        ->assertJsonPath('status', 'valid')
        ->assertJsonPath('participant_name', $secondTicket->registration->participant->name);

    $this->actingAs($organizer)
        ->postJson(route('organizer.scanner.manual', $firstEvent), [
            'ticket_code' => $manualTicket->ticket_code,
        ])
        ->assertOk()
        ->assertJsonPath('status', 'valid')
        ->assertJsonPath('participant_name', $manualTicket->registration->participant->name);

    $this->actingAs($organizer)
        ->get(route('organizer.scanner.events.show', $firstEvent))
        ->assertOk()
        ->assertSeeText($manualTicket->registration->participant->name);

    $this->assertDatabaseHas('checkins', [
        'ticket_id' => $secondTicket->id,
        'event_id' => $secondEvent->id,
        'organizer_id' => $organizer->id,
        'result' => 'valid',
    ]);

    $this->assertDatabaseHas('checkins', [
        'ticket_id' => $manualTicket->id,
        'event_id' => $firstEvent->id,
        'organizer_id' => $organizer->id,
        'result' => 'valid',
    ]);
});
