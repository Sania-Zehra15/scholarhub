<?php

namespace Database\Factories;

use App\Models\Scholarship;
use App\Models\ScholarshipStep;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScholarshipStep>
 */
class ScholarshipStepFactory extends Factory
{
    public function definition(): array
    {
        return [
            'scholarship_id' => Scholarship::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
