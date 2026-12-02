<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Role::query()->firstOrCreate(['slug' => 'participant'], ['name' => 'Participant']);
    Role::query()->firstOrCreate(['slug' => 'organizer'], ['name' => 'Organizer / Scanner']);
    Role::query()->firstOrCreate(['slug' => 'administrator'], ['name' => 'Administrator']);

    Route::middleware(['auth', 'role:participant'])->get('/_test/participant', fn () => 'OK')->name('_test.participant');
    Route::middleware(['auth', 'role:administrator'])->get('/_test/admin', fn () => 'OK')->name('_test.admin');
});

it('redirects a guest to login before role authorization', function () {
    $this->get('/_test/participant')->assertRedirect('/login');
});

it('rejects a participant from an administrator route', function () {
    $participant = User::factory()->create();
    $participant->assignRole('participant');

    $this->actingAs($participant)
        ->get('/_test/admin')
        ->assertForbidden();
});

it('allows a user with the required role', function () {
    $administrator = User::factory()->create();
    $administrator->assignRole('administrator');

    $this->actingAs($administrator)
        ->get('/_test/admin')
        ->assertOk()
        ->assertSeeText('OK');
});

it('allows a user with any one of multiple required roles', function () {
    $participant = User::factory()->create();
    $participant->assignRole('participant');

    Route::middleware(['auth', 'role:administrator,participant'])->get('/_test/multiple', fn () => 'OK');

    $this->actingAs($participant)
        ->get('/_test/multiple')
        ->assertOk();
});

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
