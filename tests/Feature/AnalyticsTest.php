<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Role;
use App\Models\User;

function analyticsUser(string $roleSlug): User
{
    $role = Role::query()->firstOrCreate(['slug' => $roleSlug], ['name' => ucfirst($roleSlug)]);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    return $user;
}

it('allows an administrator to open the analytics dashboard', function () {
    $administrator = analyticsUser('administrator');

    $this->actingAs($administrator)
        ->get('/admin/dashboard')
        ->assertOk()
        ->assertSeeText('Pendaftaran 7 Hari Terakhir');
});

it('allows an organizer to open reports for owned events', function () {
    $organizer = analyticsUser('organizer');
    $category = Category::factory()->create(['is_active' => true]);

    Event::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
    ]);

    $this->actingAs($organizer)
        ->get('/organizer/reports')
        ->assertOk()
        ->assertSeeText('Laporan Peserta');
});

it('forbids a participant from the administrator analytics dashboard', function () {
    $participant = analyticsUser('participant');

    $this->actingAs($participant)
        ->get('/admin/dashboard')
        ->assertForbidden();
});

it('forbids an organizer from exporting another organizer event', function () {
    $owner = analyticsUser('organizer');
    $other = analyticsUser('organizer');
    $category = Category::factory()->create(['is_active' => true]);

    $event = Event::factory()->create([
        'organizer_id' => $owner->id,
        'category_id' => $category->id,
    ]);

    $this->actingAs($other)
        ->get('/organizer/reports/events/'.$event->id.'/export')
        ->assertForbidden();
});
