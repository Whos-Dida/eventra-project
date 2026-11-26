<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\OrganizerEventAccess;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganizerEventAccess>
 */
class OrganizerEventAccessFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organizer_id' => User::factory(),
            'event_id' => Event::factory(),
            'granted_by' => User::factory(),
            'invitation_token_hash' => hash('sha256', fake()->sha256()),
            'invitation_expires_at' => now()->addDay(),
            'invitation_used_at' => null,
            'revoked_at' => null,
        ];
    }
}
