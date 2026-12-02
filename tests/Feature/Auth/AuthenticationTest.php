<?php

use App\Models\Role;
use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertOk();
});

test('participant users are redirected to the participant dashboard', function () {
    $participantRole = Role::factory()->create(['name' => 'Participant', 'slug' => 'participant']);
    $user = User::factory()->create();
    $user->roles()->attach($participantRole);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('participant.dashboard', absolute: false));
});

test('organizer users are redirected to the organizer dashboard', function () {
    $role = Role::query()->firstOrCreate(['slug' => 'organizer'], ['name' => 'Organizer / Scanner']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('organizer.dashboard', absolute: false));
});

test('administrator users are redirected to the admin dashboard', function () {
    $role = Role::factory()->create(['name' => 'Administrator', 'slug' => 'administrator']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('admin.dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
