<?php

use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\FieldOfStudy;
use App\Models\Scholarship;
use App\Models\ScholarshipDocument;
use App\Models\ScholarshipStep;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('database seeder creates 14 countries, 5 degree levels, fields, and 1 admin', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Country::count())->toBe(14)
        ->and(Country::where('slug', 'pakistan')->exists())->toBeTrue()
        ->and(DegreeLevel::count())->toBe(5)
        ->and(FieldOfStudy::count())->toBeGreaterThanOrEqual(8)
        ->and(User::where('is_admin', true)->count())->toBe(1);
});

test('scholarship scopes filter open, published, expired, rolling, and multi-criteria cleanly', function () {
    $pakistan = Country::factory()->create(['name' => 'Pakistan', 'slug' => 'pakistan']);
    $germany = Country::factory()->create(['name' => 'Germany', 'slug' => 'germany']);
    $masters = DegreeLevel::factory()->create(['name' => "Master's", 'slug' => 'masters']);
    $cs = FieldOfStudy::factory()->create(['name' => 'Computer Science', 'slug' => 'computer-science']);

    $openIntl = Scholarship::factory()->published()->international()->create([
        'country_id' => $germany->id,
        'title' => 'DAAD EPOS Fellowship',
        'ielts_requirement' => Scholarship::IELTS_WAIVED_EPC,
        'has_application_fee' => false,
    ]);
    $openIntl->degreeLevels()->attach($masters);
    $openIntl->fieldsOfStudy()->attach($cs);

    ScholarshipDocument::factory()->create(['scholarship_id' => $openIntl->id, 'sort_order' => 1]);
    ScholarshipStep::factory()->create(['scholarship_id' => $openIntl->id, 'sort_order' => 1]);

    Scholarship::factory()->published()->national()->expired()->create([
        'country_id' => $pakistan->id,
        'title' => 'Expired National Grant',
    ]);

    Scholarship::factory()->published()->international()->rolling()->create([
        'country_id' => $germany->id,
        'title' => 'Rolling Lab Fellowship',
    ]);

    Scholarship::factory()->draft()->create([
        'country_id' => $pakistan->id,
        'title' => 'Draft Hidden Grant',
    ]);

    expect(Scholarship::published()->count())->toBe(3)
        ->and(Scholarship::open()->count())->toBe(2)
        ->and(Scholarship::needsVerification()->count())->toBe(1);

    $filtered = Scholarship::open()
        ->with(['country', 'degreeLevels', 'fieldsOfStudy', 'documents', 'steps'])
        ->filter([
            'type' => Scholarship::TYPE_INTERNATIONAL,
            'country' => 'germany',
            'level' => 'masters',
            'field' => 'computer-science',
            'ielts' => Scholarship::IELTS_WAIVED_EPC,
            'fee' => 'free',
            'q' => 'DAAD',
        ])
        ->get();

    expect($filtered)->toHaveCount(1)
        ->and($filtered->first()->id)->toBe($openIntl->id)
        ->and($filtered->first()->documents)->toHaveCount(1)
        ->and($filtered->first()->steps)->toHaveCount(1);
});
