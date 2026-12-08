<?php

namespace Database\Seeders;

use App\Models\FieldOfStudy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FieldOfStudySeeder extends Seeder
{
    public function run(): void
    {
        $fields = [
            'Computer Science & IT',
            'Engineering',
            'Medicine & Health Sciences',
            'Business & Economics',
            'Natural Sciences',
            'Social Sciences & Humanities',
            'Agriculture & Environment',
            'Arts & Design',
            'Law & Public Policy',
            'Education',
        ];

        foreach ($fields as $field) {
            FieldOfStudy::query()->updateOrCreate(
                ['slug' => Str::slug($field)],
                ['name' => $field]
            );
        }
    }
}
