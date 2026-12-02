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
        ->assertSeeText('Daftar Pengguna')
        ->assertDontSee('/admin/users/role');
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
