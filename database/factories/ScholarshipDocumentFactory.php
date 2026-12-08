<?php

namespace Database\Factories;

use App\Models\Scholarship;
use App\Models\ScholarshipDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScholarshipDocument>
 */
class ScholarshipDocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'scholarship_id' => Scholarship::factory(),
            'name' => fake()->words(3, true),
            'note' => fake()->sentence(),
            'is_required' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
