<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Conference;
use App\Models\Venue;

class ConferenceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Conference::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'region' => fake()->word(),
            'description' => fake()->text(),
            'location' => fake()->word(),
            'starts_at' => fake()->dateTime(),
            'ends_at' => fake()->dateTime(),
            'status' => fake()->word(),
            'venue_id' => Venue::factory(),
        ];
    }
}
