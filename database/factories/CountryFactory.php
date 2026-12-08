<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Country>
 */
class CountryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->country();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'code' => strtoupper(fake()->unique()->lexify('??')),
            'flag' => '🌍',
            'overview' => fake()->paragraph(),
            'study_system' => fake()->paragraph(),
            'living_cost' => fake()->sentence(),
            'language_info' => fake()->sentence(),
            'visa_info' => fake()->paragraph(),
            'is_active' => true,
        ];
    }
}
