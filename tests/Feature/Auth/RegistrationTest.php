<?php

use App\Models\Role;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertOk();
});

test('new users register as participants and enter the participant dashboard', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('participant.dashboard', absolute: false));

    $this->assertDatabaseHas('user_roles', [
        'user_id' => auth()->id(),
        'role_id' => Role::where('slug', 'participant')->value('id'),
    ]);
});
