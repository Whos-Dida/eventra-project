<?php

namespace Database\Factories;

use App\Models\Checkin;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Checkin>
 */
class CheckinFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'event_id' => Event::factory(),
            'organizer_id' => User::factory(),
            'checked_in_at' => now(),
            'method' => 'manual',
            'result' => 'valid',
        ];
    }
}
