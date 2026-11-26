<?php

use App\Models\Role;
use App\Models\User;

function adminUserForManagement(): User
{
    $role = Role::query()->firstOrCreate(['slug' => 'administrator'], ['name' => 'Administrator']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    return $user;
}

function participantForManagement(): User
{
    $role = Role::query()->firstOrCreate(['slug' => 'participant'], ['name' => 'Participant']);
    $user = User::factory()->create();
    $user->roles()->attach($role);

    return $user;
}

it('allows an administrator to view the user management page', function () {
    $administrator = adminUserForManagement();

    $this->actingAs($administrator)
        ->get('/admin/users')
        ->assertOk()
        ->assertSeeText('Daftar Pengguna');
});

it('forbids a participant from viewing user management', function () {
    $participant = participantForManagement();

    $this->actingAs($participant)
        ->get('/admin/users')
        ->assertForbidden();
});

it('allows an administrator to permanently delete a participant', function () {
    $administrator = adminUserForManagement();
    $participant = participantForManagement();

    $this->actingAs($administrator)
        ->delete('/admin/users/'.$participant->id)
        ->assertRedirect();

    $this->assertModelMissing($participant);
});

it('prevents an administrator from deleting their own account', function () {
    $administrator = adminUserForManagement();

    $this->actingAs($administrator)
        ->delete('/admin/users/'.$administrator->id)
        ->assertRedirect()
        ->assertSessionHas('error');

    $this->assertModelExists($administrator);
});

it('prevents an administrator from deleting another administrator', function () {
    $administrator = adminUserForManagement();
    $otherAdministrator = adminUserForManagement();

    $this->actingAs($administrator)
        ->delete('/admin/users/'.$otherAdministrator->id)
        ->assertRedirect()
        ->assertSessionHas('error');

    $this->assertModelExists($otherAdministrator);
});

it('allows an administrator to promote a participant to organizer by email', function () {
    Role::query()->firstOrCreate(['slug' => 'organizer'], ['name' => 'Organizer']);
    $administrator = adminUserForManagement();
    $participant = participantForManagement();

    $this->actingAs($administrator)
        ->patch('/admin/users/role', [
            'email' => $participant->email,
            'role' => 'organizer',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($participant->fresh()->hasRole('organizer'))->toBeTrue()
        ->and($participant->fresh()->hasRole('participant'))->toBeFalse();
});

it('prevents an administrator from changing their own role', function () {
    Role::query()->firstOrCreate(['slug' => 'participant'], ['name' => 'Participant']);
    $administrator = adminUserForManagement();

    $this->actingAs($administrator)
        ->patch('/admin/users/role', [
            'email' => $administrator->email,
            'role' => 'participant',
        ])
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($administrator->fresh()->hasRole('administrator'))->toBeTrue();
});
