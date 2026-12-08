<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Scholarship;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Scholarship>
 */
class ScholarshipFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'country_id' => Country::factory(),
            'type' => Scholarship::TYPE_INTERNATIONAL,
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'provider' => fake()->company(),
            'funding_type' => Scholarship::FUNDING_FULL,
            'summary' => fake()->paragraph(),
            'benefits' => "- Full tuition coverage\n- Monthly stipend",
            'eligibility' => "- Pakistani nationality\n- Strong academic record",
            'ielts_requirement' => Scholarship::IELTS_WAIVED_EPC,
            'has_application_fee' => false,
            'application_fee_note' => null,
            'opens_at' => now()->subDays(10)->toDateString(),
            'deadline' => now()->addDays(45)->toDateString(),
            'deadline_type' => Scholarship::DEADLINE_FIXED,
            'official_url' => 'https://example.org/scholarships/'.Str::slug($title),
            'status' => Scholarship::STATUS_PUBLISHED,
            'verified_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => Scholarship::STATUS_DRAFT]);
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => Scholarship::STATUS_PUBLISHED]);
    }

    public function national(): static
    {
        return $this->state(fn () => ['type' => Scholarship::TYPE_NATIONAL]);
    }

    public function international(): static
    {
        return $this->state(fn () => ['type' => Scholarship::TYPE_INTERNATIONAL]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'deadline_type' => Scholarship::DEADLINE_FIXED,
            'deadline' => now()->subDays(5)->toDateString(),
        ]);
    }

    public function rolling(): static
    {
        return $this->state(fn () => [
            'deadline_type' => Scholarship::DEADLINE_ROLLING,
            'deadline' => null,
        ]);
    }

    public function staleVerification(): static
    {
        return $this->state(fn () => [
            'verified_at' => now()->subDays(75),
        ]);
    }
}
