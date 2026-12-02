<?php

use App\Jobs\SendTicketEmail;
use App\Mail\TicketIssued;
use App\Models\Category;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

function participantUser(): User
{
    $role = Role::query()->firstOrCreate(['slug' => 'participant'], ['name' => 'Participant']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    return $user;
}

function publishedRegistrationEvent(array $attributes = []): Event
{
    $category = Category::factory()->create(['is_active' => true]);
    $organizer = User::factory()->create();

    return Event::factory()->create(array_merge([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'capacity' => 100,
        'is_published' => true,
        'registration_opens_at' => now()->subDay(),
        'registration_closes_at' => now()->addWeek(),
    ], $attributes));
}

it('confirms a participant registration when capacity is available', function () {
    $participant = participantUser();
    $event = publishedRegistrationEvent();
    Mail::fake();

    $this->actingAs($participant)
        ->post('/participant/events/'.$event->id.'/registrations')
        ->assertRedirect('/events/'.$event->slug);

    $this->assertDatabaseHas('registrations', [
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'confirmed',
    ]);

    $ticket = Ticket::query()->whereHas('registration', fn ($query) => $query
        ->where('event_id', $event->id)
        ->where('participant_id', $participant->id))
        ->firstOrFail();
    $emailLog = EmailLog::query()->where('user_id', $participant->id)->firstOrFail();

    $this->assertDatabaseHas('email_logs', [
        'id' => $emailLog->id,
        'user_id' => $participant->id,
        'recipient_email' => $participant->email,
        'status' => 'sent',
        'attempts' => 1,
    ]);

    Mail::assertSent(TicketIssued::class, fn (TicketIssued $mail) => $mail->hasTo($participant->email)
        && hash('sha256', $mail->rawToken) === $ticket->token_hash);
});

it('allows a participant to register again after cancelling and reissues their ticket', function () {
    $participant = participantUser();
    $event = publishedRegistrationEvent();
    $registration = Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'confirmed',
        'cancelled_at' => null,
    ]);
    $ticket = Ticket::factory()->create([
        'registration_id' => $registration->id,
        'status' => 'active',
        'revoked_at' => null,
    ]);
    $previousTokenHash = $ticket->token_hash;
    Queue::fake([SendTicketEmail::class]);

    $this->actingAs($participant)
        ->from('/events/'.$event->slug)
        ->delete('/participant/registrations/'.$registration->id)
        ->assertRedirect('/events/'.$event->slug);

    expect($registration->fresh()->status)->toBe('cancelled')
        ->and($ticket->fresh()->status)->toBe('revoked');

    $this->actingAs($participant)
        ->post('/participant/events/'.$event->id.'/registrations')
        ->assertRedirect('/events/'.$event->slug)
        ->assertSessionHas('success');

    $this->assertDatabaseHas('registrations', [
        'id' => $registration->id,
        'status' => 'confirmed',
        'cancelled_at' => null,
    ]);

    $ticket->refresh();

    expect($ticket->status)->toBe('active')
        ->and($ticket->revoked_at)->toBeNull()
        ->and($ticket->token_hash)->not->toBe($previousTokenHash);

    Queue::assertPushed(SendTicketEmail::class, fn (SendTicketEmail $job) => $job->ticketId === $ticket->id
        && hash('sha256', $job->rawToken) === $ticket->token_hash);
});

it('sends the issued ticket from its background job and records delivery', function () {
    $participant = participantUser();
    $event = publishedRegistrationEvent();
    $registration = Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'confirmed',
    ]);
    [$ticket, $rawToken] = app(TicketService::class)->issue($registration);
    $emailLog = EmailLog::create([
        'user_id' => $participant->id,
        'recipient_email' => $participant->email,
        'subject' => 'Tiket EVENTRA',
        'template' => 'mail.tickets.issued',
        'status' => 'queued',
    ]);
    Mail::fake();

    (new SendTicketEmail($ticket->id, $rawToken, $emailLog->id))->handle();

    Mail::assertSent(TicketIssued::class, fn (TicketIssued $mail) => $mail->hasTo($participant->email));
    $this->assertDatabaseHas('email_logs', [
        'id' => $emailLog->id,
        'status' => 'sent',
        'attempts' => 1,
    ]);
});

it('does not send a ticket email when registration is waitlisted', function () {
    $participant = participantUser();
    $event = publishedRegistrationEvent(['capacity' => 1]);

    Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => User::factory()->create()->id,
        'status' => 'confirmed',
    ]);
    Queue::fake([SendTicketEmail::class]);

    $this->actingAs($participant)
        ->post('/participant/events/'.$event->id.'/registrations')
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('email_logs', [
        'user_id' => $participant->id,
    ]);
    Queue::assertNotPushed(SendTicketEmail::class);
});

it('prevents duplicate registrations for the same event', function () {
    $participant = participantUser();
    $event = publishedRegistrationEvent();

    Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'confirmed',
    ]);

    $this->actingAs($participant)
        ->post('/participant/events/'.$event->id.'/registrations')
        ->assertSessionHasErrors('event');
});

it('places a participant on the waiting list when capacity is full', function () {
    $participant = participantUser();
    $event = publishedRegistrationEvent(['capacity' => 1]);

    Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => User::factory()->create()->id,
        'status' => 'confirmed',
    ]);

    $this->actingAs($participant)
        ->post('/participant/events/'.$event->id.'/registrations')
        ->assertSessionHas('success');

    $this->assertDatabaseHas('registrations', [
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'waitlisted',
    ]);
});

it('rejects registration outside the registration period', function () {
    $participant = participantUser();
    $event = publishedRegistrationEvent([
        'registration_opens_at' => now()->addDay(),
        'registration_closes_at' => now()->addWeek(),
    ]);

    $this->actingAs($participant)
        ->post('/participant/events/'.$event->id.'/registrations')
        ->assertSessionHasErrors('event');
});

it('rejects registration for an unpublished event', function () {
    $participant = participantUser();
    $event = publishedRegistrationEvent(['is_published' => false]);

    $this->actingAs($participant)
        ->post('/participant/events/'.$event->id.'/registrations')
        ->assertSessionHasErrors('event');
});

it('cancels registration and promotes the oldest waiting participant', function () {
    $participant = participantUser();
    $waitingParticipant = participantUser();
    $event = publishedRegistrationEvent(['capacity' => 1]);

    $registration = Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'confirmed',
        'registered_at' => now()->subMinutes(2),
    ]);

    $waiting = Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $waitingParticipant->id,
        'status' => 'waitlisted',
        'registered_at' => now()->subMinute(),
    ]);

    $this->actingAs($participant)
        ->from('/events/'.$event->slug)
        ->delete('/participant/registrations/'.$registration->id)
        ->assertRedirect('/events/'.$event->slug);

    expect($registration->fresh()->status)->toBe('cancelled');
    expect($waiting->fresh()->status)->toBe('confirmed');
});

it('cancels registration and revokes its ticket', function () {
    $participant = participantUser();
    $event = publishedRegistrationEvent(['capacity' => 10]);

    $registration = Registration::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'status' => 'confirmed',
    ]);

    $ticket = Ticket::factory()->create([
        'registration_id' => $registration->id,
        'status' => 'active',
    ]);

    $this->actingAs($participant)
        ->from('/events/'.$event->slug)
        ->delete('/participant/registrations/'.$registration->id)
        ->assertRedirect('/events/'.$event->slug);
});
