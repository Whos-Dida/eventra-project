<?php

namespace Database\Factories;

use App\Models\Registration;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $rawToken = Str::random(64);

        return [
            'registration_id' => Registration::factory(),
            'ticket_code' => 'EVT-'.strtoupper(Str::random(12)),
            'token_hash' => hash('sha256', $rawToken),
            'status' => 'active',
            'issued_at' => now(),
            'revoked_at' => null,
        ];
    }
}
