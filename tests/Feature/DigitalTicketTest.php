<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Role;
use App\Models\User;
use App\Services\TicketService;

function ticketParticipant(): User
{
    $role = Role::query()->firstOrCreate(['slug' => 'participant'], ['name' => 'Participant']);
    $participant = User::factory()->create();
    $participant->roles()->attach($role);

    return $participant;
}

function confirmedTicketRegistration(User $participant): Registration
{
    $category = Category::factory()->create(['is_active' => true]);
    $organizer = User::factory()->create();
    $event = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'is_published' => true,
    ]);

    return Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'confirmed',
    ]);
}

it('issues a unique ticket and stores only the SHA-256 token hash', function () {
    $participant = ticketParticipant();
    $registration = confirmedTicketRegistration($participant);

    [$ticket, $rawToken] = app(TicketService::class)->issue($registration);

    expect($ticket->ticket_code)->toStartWith('EVT-')
        ->and($ticket->token_hash)->toBe(hash('sha256', $rawToken))
        ->and(strlen($ticket->token_hash))->toBe(64)
        ->and($ticket->status)->toBe('active');

    $this->assertDatabaseHas('tickets', [
        'registration_id' => $registration->id,
        'token_hash' => hash('sha256', $rawToken),
    ]);

    $this->assertDatabaseMissing('tickets', ['token_hash' => $rawToken]);
});

it('does not issue a ticket for a waitlisted registration', function () {
    $participant = ticketParticipant();
    $registration = confirmedTicketRegistration($participant);
    $registration->update(['status' => 'waitlisted']);

    expect(fn () => app(TicketService::class)->issue($registration))
        ->toThrow(RuntimeException::class);
});

it('allows an owner to view and download their ticket QR', function () {
    $participant = ticketParticipant();
    $registration = confirmedTicketRegistration($participant);
    [$ticket] = app(TicketService::class)->issue($registration);

    $this->actingAs($participant)
        ->get('/participant/tickets/'.$ticket->id)
        ->assertOk()
        ->assertSeeText($ticket->ticket_code);

    $this->actingAs($participant)
        ->get('/participant/tickets/'.$ticket->id.'/qr')
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png');
});

it('forbids a participant from accessing another participant ticket', function () {
    $owner = ticketParticipant();
    $other = ticketParticipant();
    $registration = confirmedTicketRegistration($owner);
    [$ticket] = app(TicketService::class)->issue($registration);

    $this->actingAs($other)
        ->get('/participant/tickets/'.$ticket->id)
        ->assertForbidden();
});
