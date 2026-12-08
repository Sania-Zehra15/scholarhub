<?php

namespace Database\Factories;

use App\Models\Submission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'title' => fake()->sentence(4),
            'url' => 'https://example.org/scholarship-call',
            'details' => fake()->paragraph(),
            'status' => Submission::STATUS_PENDING,
        ];
    }
}
