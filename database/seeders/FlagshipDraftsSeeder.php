<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\Scholarship;
use Illuminate\Database\Seeder;

class FlagshipDraftsSeeder extends Seeder
{
    /**
     * Seeds unverified DRAFT stubs for the starting programmes listed in docs/SRS.md.
     * Deadlines, funding details, and eligibility must be verified on official sites before publishing.
     */
    public function run(): void
    {
        $levels = DegreeLevel::query()->pluck('id', 'slug');
        $countries = Country::query()->pluck('id', 'slug');

        $stubs = [
            ['country' => 'pakistan', 'type' => Scholarship::TYPE_NATIONAL, 'title' => 'HEC Scholarships & Provincial Endowment Funds', 'slug' => 'hec-scholarships-draft', 'url' => 'https://www.hec.gov.pk/'],
            ['country' => 'china', 'type' => Scholarship::TYPE_INTERNATIONAL, 'title' => 'Chinese Government Scholarship (CSC)', 'slug' => 'csc-scholarship-draft', 'url' => 'https://www.campuschina.org/'],
            ['country' => 'japan', 'type' => Scholarship::TYPE_INTERNATIONAL, 'title' => 'MEXT Scholarship (Japan)', 'slug' => 'mext-scholarship-draft', 'url' => 'https://www.studyinjapan.go.jp/'],
            ['country' => 'south-korea', 'type' => Scholarship::TYPE_INTERNATIONAL, 'title' => 'Global Korea Scholarship (GKS)', 'slug' => 'gks-scholarship-draft', 'url' => 'https://www.studyinkorea.go.kr/'],
            ['country' => 'hungary', 'type' => Scholarship::TYPE_INTERNATIONAL, 'title' => 'Stipendium Hungaricum', 'slug' => 'stipendium-hungaricum-draft', 'url' => 'https://stipendiumhungaricum.hu/'],
            ['country' => 'germany', 'type' => Scholarship::TYPE_INTERNATIONAL, 'title' => 'DAAD Scholarships (Germany)', 'slug' => 'daad-scholarships-draft', 'url' => 'https://www.daad.de/en/'],
            ['country' => 'usa', 'type' => Scholarship::TYPE_INTERNATIONAL, 'title' => 'Fulbright Scholarship Program', 'slug' => 'fulbright-scholarship-draft', 'url' => 'https://www.usefp.org/'],
        ];

        foreach ($stubs as $stub) {
            $countryId = $countries[$stub['country']] ?? null;
            if (! $countryId) {
                continue;
            }

            $scholarship = Scholarship::query()->firstOrCreate(
                ['slug' => $stub['slug']],
                [
                    'country_id' => $countryId,
                    'type' => $stub['type'],
                    'title' => $stub['title'],
                    'funding_type' => Scholarship::FUNDING_FULL,
                    'summary' => 'Draft entry — confirm exact funding, eligibility, required documents, and closing dates on the official portal before publishing.',
                    'ielts_requirement' => Scholarship::IELTS_OPTIONAL,
                    'has_application_fee' => false,
                    'deadline_type' => Scholarship::DEADLINE_VARIES,
                    'deadline' => null,
                    'official_url' => $stub['url'],
                    'status' => Scholarship::STATUS_DRAFT,
                    'verified_at' => null,
                ]
            );

            if ($scholarship->wasRecentlyCreated && isset($levels['masters'])) {
                $scholarship->degreeLevels()->sync([$levels['masters']]);
            }
        }
    }
}
