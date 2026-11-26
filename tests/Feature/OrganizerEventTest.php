<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Role;
use App\Models\User;

function organizerUser(): User
{
    $role = Role::query()->firstOrCreate(['slug' => 'organizer'], ['name' => 'Organizer']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    return $user;
}

it('allows an organizer to create an event', function () {
    $organizer = organizerUser();
    $category = Category::factory()->create(['is_active' => true]);

    $response = $this->actingAs($organizer)->post('/organizer/events', [
        'title' => 'Konferensi EVENTRA',
        'category_id' => $category->id,
        'description' => 'Acara teknologi untuk komunitas.',
        'location' => 'Jakarta Convention Center',
        'capacity' => 250,
        'starts_at' => now()->addMonth()->format('Y-m-d H:i'),
        'ends_at' => now()->addMonth()->addHours(4)->format('Y-m-d H:i'),
        'registration_opens_at' => now()->addDay()->format('Y-m-d H:i'),
        'registration_closes_at' => now()->addMonth()->subDay()->format('Y-m-d H:i'),
        'is_published' => '1',
    ]);

    $event = Event::query()->where('title', 'Konferensi EVENTRA')->firstOrFail();

    $response->assertRedirect(route('organizer.events.show', $event, absolute: false));
    expect($event->organizer_id)->toBe($organizer->id);
    expect($event->slug)->toBe('konferensi-eventra');
});

it('allows only the owner to edit an event', function () {
    $owner = organizerUser();
    $otherOrganizer = organizerUser();
    $category = Category::factory()->create(['is_active' => true]);
    $event = Event::factory()->create([
        'organizer_id' => $owner->id,
        'category_id' => $category->id,
    ]);

    $this->actingAs($owner)
        ->get('/organizer/events/'.$event->id.'/edit')
        ->assertOk();

    $this->actingAs($otherOrganizer)
        ->get('/organizer/events/'.$event->id.'/edit')
        ->assertForbidden();
});

it('prevents a participant from creating an event', function () {
    $participantRole = Role::query()->firstOrCreate(['slug' => 'participant'], ['name' => 'Participant']);
    $participant = User::factory()->create();
    $participant->roles()->attach($participantRole);

    $this->actingAs($participant)
        ->get('/organizer/events/create')
        ->assertForbidden();
});

it('toggles event publication for the owner', function () {
    $organizer = organizerUser();
    $category = Category::factory()->create(['is_active' => true]);
    $event = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'is_published' => false,
    ]);

    $this->actingAs($organizer)
        ->patch('/organizer/events/'.$event->id.'/publication')
        ->assertRedirect();

    expect($event->fresh()->is_published)->toBeTrue();
});

it('does not allow a published event with registrations to be deleted', function () {
    $organizer = organizerUser();
    $category = Category::factory()->create(['is_active' => true]);
    $event = Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'is_published' => true,
    ]);

    $this->actingAs($organizer)
        ->delete('/organizer/events/'.$event->id)
        ->assertForbidden();
});
