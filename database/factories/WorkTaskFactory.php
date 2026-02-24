<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\WorkTask;
use App\Models\Call;
use App\Models\ResolutionType;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WorkTask>
 */
class WorkTaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'call_id' => Call::factory(),
            'resolution_type_id' => ResolutionType::factory(),
            'work_started_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'work_completed_at' => $this->faker->optional()->dateTimeBetween('-29 days', 'now'),
            'created_at' => $this->faker->dateTimeBetween('-60 days', 'now'),
            'updated_at' => now(),
        ];
    }
}
