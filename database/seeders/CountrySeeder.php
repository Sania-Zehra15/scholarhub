<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            ['name' => 'Pakistan', 'code' => 'PK', 'flag' => '🇵🇰'],
            ['name' => 'China', 'code' => 'CN', 'flag' => '🇨🇳'],
            ['name' => 'Japan', 'code' => 'JP', 'flag' => '🇯🇵'],
            ['name' => 'South Korea', 'code' => 'KR', 'flag' => '🇰🇷'],
            ['name' => 'Hungary', 'code' => 'HU', 'flag' => '🇭🇺'],
            ['name' => 'Taiwan', 'code' => 'TW', 'flag' => '🇹🇼'],
            ['name' => 'Italy', 'code' => 'IT', 'flag' => '🇮🇹'],
            ['name' => 'Turkey', 'code' => 'TR', 'flag' => '🇹🇷'],
            ['name' => 'Australia', 'code' => 'AU', 'flag' => '🇦🇺'],
            ['name' => 'Germany', 'code' => 'DE', 'flag' => '🇩🇪'],
            ['name' => 'USA', 'code' => 'US', 'flag' => '🇺🇸'],
            ['name' => 'Canada', 'code' => 'CA', 'flag' => '🇨🇦'],
            ['name' => 'Saudi Arabia', 'code' => 'SA', 'flag' => '🇸🇦'],
            ['name' => 'Iran', 'code' => 'IR', 'flag' => '🇮🇷'],
        ];

        foreach ($countries as $country) {
            Country::query()->updateOrCreate(
                ['slug' => Str::slug($country['name'])],
                [
                    'name' => $country['name'],
                    'code' => $country['code'],
                    'flag' => $country['flag'],
                    'is_active' => true,
                ]
            );
        }
    }
}
