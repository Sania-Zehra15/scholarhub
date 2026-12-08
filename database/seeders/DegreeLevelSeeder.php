<?php

namespace Database\Seeders;

use App\Models\DegreeLevel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DegreeLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            [
                'name' => "Bachelor's",
                'slug' => 'bachelors',
                'sort_order' => 1,
                'guidance' => 'Guidance for undergraduate applicants: focus on FSc/A-Level equivalence, attested transcripts, motivation letters, and language requirements.',
            ],
            [
                'name' => "Master's",
                'slug' => 'masters',
                'sort_order' => 2,
                'guidance' => 'Guidance for Master\'s applicants: prepare attested Bachelor\'s degree & transcripts, Statement of Purpose, 2 academic recommendation letters, and CV.',
            ],
            [
                'name' => 'PhD',
                'slug' => 'phd',
                'sort_order' => 3,
                'guidance' => 'Guidance for PhD applicants: identify potential supervisors early, draft a concise research proposal, and highlight publications or thesis work.',
            ],
            [
                'name' => 'Internship',
                'slug' => 'internship',
                'sort_order' => 4,
                'guidance' => 'Guidance for research and professional internships: emphasize hands-on projects, GitHub/portfolio links, and a focused cover letter.',
            ],
            [
                'name' => 'Diploma',
                'slug' => 'diploma',
                'sort_order' => 5,
                'guidance' => 'Guidance for diploma and short-course applicants: check technical prerequisites, certificate attestation, and sponsorship coverage.',
            ],
        ];

        foreach ($levels as $level) {
            DegreeLevel::query()->updateOrCreate(
                ['slug' => $level['slug'] ?? Str::slug($level['name'])],
                [
                    'name' => $level['name'],
                    'sort_order' => $level['sort_order'],
                    'guidance' => $level['guidance'],
                ]
            );
        }
    }
}
