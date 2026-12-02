<?php

use App\Models\Role;
use App\Models\User;

it('allows a participant to open the participant dashboard', function () {
    $role = Role::factory()->create(['name' => 'Participant', 'slug' => 'participant']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    $this->actingAs($user)
        ->get('/participant/dashboard')
        ->assertOk()
        ->assertSeeText('Dashboard Peserta');
});

it('forbids a participant from the organizer dashboard', function () {
    $role = Role::factory()->create(['name' => 'Participant', 'slug' => 'participant']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    $this->actingAs($user)
        ->get('/organizer/dashboard')
        ->assertForbidden();
});

it('allows an organizer to open the organizer dashboard', function () {
    $role = Role::query()->firstOrCreate(['slug' => 'organizer'], ['name' => 'Organizer / Scanner']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    $this->actingAs($user)
        ->get('/organizer/dashboard')
        ->assertOk()
        ->assertSeeText('Dashboard Organizer');
});

it('redirects an organizer to the organizer dashboard', function () {
    $role = Role::query()->firstOrCreate(['slug' => 'organizer'], ['name' => 'Organizer / Scanner']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertRedirect(route('organizer.dashboard'));
});

it('allows an administrator to open the admin dashboard', function () {
    $role = Role::factory()->create(['name' => 'Administrator', 'slug' => 'administrator']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    $this->actingAs($user)
        ->get('/admin/dashboard')
        ->assertOk()
        ->assertSeeText('Dashboard Administrator');
});

it('forbids a guest from role dashboards', function () {
    $this->get('/participant/dashboard')->assertRedirect('/login');
    $this->get('/organizer/dashboard')->assertRedirect('/login');
    $this->get('/admin/dashboard')->assertRedirect('/login');
});
