<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);
        $startsAt = Carbon::instance(fake()->dateTimeBetween('+1 week', '+2 months'));
        $endsAt = (clone $startsAt)->addHours(fake()->numberBetween(2, 8));
        $registrationOpensAt = (clone $startsAt)->subWeeks(4);
        $registrationClosesAt = (clone $startsAt)->subHour();

        return [
            'organizer_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('####'),
            'description' => fake()->paragraphs(3, true),
            'location' => fake()->address(),
            'cover_image' => null,
            'capacity' => fake()->numberBetween(20, 500),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'registration_opens_at' => $registrationOpensAt,
            'registration_closes_at' => $registrationClosesAt,
            'is_published' => true,
        ];
    }
}
