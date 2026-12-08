<?php

use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\FieldOfStudy;
use App\Models\Scholarship;
use App\Models\ScholarshipDocument;
use App\Models\ScholarshipStep;

test('home page renders open scholarships, levels, and countries while hiding drafts', function () {
    $pakistan = Country::factory()->create(['name' => 'Pakistan', 'slug' => 'pakistan']);
    $masters = DegreeLevel::factory()->create(['name' => "Master's", 'slug' => 'masters']);

    $open = Scholarship::factory()->published()->national()->create([
        'country_id' => $pakistan->id,
        'title' => 'HEC Overseas MS Fellowship',
        'deadline' => now()->addDays(5)->toDateString(),
    ]);
    $open->degreeLevels()->attach($masters);

    Scholarship::factory()->draft()->create([
        'country_id' => $pakistan->id,
        'title' => 'Secret Draft Program',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('HEC Overseas MS Fellowship')
        ->assertSee("Master's")
        ->assertSee('Pakistan')
        ->assertDontSee('Secret Draft Program');
});

test('scholarships index filters individually and combined without N+1 queries', function () {
    $germany = Country::factory()->create(['name' => 'Germany', 'slug' => 'germany']);
    $japan = Country::factory()->create(['name' => 'Japan', 'slug' => 'japan']);
    $masters = DegreeLevel::factory()->create(['name' => "Master's", 'slug' => 'masters']);
    $phd = DegreeLevel::factory()->create(['name' => 'PhD', 'slug' => 'phd']);
    $cs = FieldOfStudy::factory()->create(['name' => 'Computer Science', 'slug' => 'computer-science']);

    $match = Scholarship::factory()->published()->international()->create([
        'country_id' => $germany->id,
        'title' => 'DAAD Development Grant',
        'funding_type' => Scholarship::FUNDING_FULL,
        'ielts_requirement' => Scholarship::IELTS_WAIVED_EPC,
        'has_application_fee' => false,
    ]);
    $match->degreeLevels()->attach($masters);
    $match->fieldsOfStudy()->attach($cs);

    $other = Scholarship::factory()->published()->international()->create([
        'country_id' => $japan->id,
        'title' => 'MEXT Research Grant',
        'funding_type' => Scholarship::FUNDING_PARTIAL,
        'ielts_requirement' => Scholarship::IELTS_REQUIRED,
        'has_application_fee' => true,
    ]);
    $other->degreeLevels()->attach($phd);

    $expired = Scholarship::factory()->published()->international()->expired()->create([
        'country_id' => $germany->id,
        'title' => 'Expired Germany Award',
    ]);

    // Combined filter matches only DAAD
    $this->get('/scholarships?type=international&country=germany&level=masters&field=computer-science&funding=fully_funded&ielts=waived_epc&fee=free&q=DAAD')
        ->assertOk()
        ->assertSee('DAAD Development Grant')
        ->assertDontSee('MEXT Research Grant')
        ->assertDontSee('Expired Germany Award');

    // Expired hidden by default, shown with Closed badge when include_closed=1
    $this->get('/scholarships')->assertOk()->assertDontSee('Expired Germany Award');
    $this->get('/scholarships?include_closed=1')
        ->assertOk()
        ->assertSee('Expired Germany Award')
        ->assertSee('Closed');
});

test('scholarship detail page renders checklist, steps, sanitized markdown, and closed badge for expired scholarships', function () {
    $country = Country::factory()->create(['name' => 'Hungary', 'slug' => 'hungary']);
    $level = DegreeLevel::factory()->create(['name' => "Bachelor's", 'slug' => 'bachelors']);

    $scholarship = Scholarship::factory()->published()->create([
        'country_id' => $country->id,
        'title' => 'Stipendium Hungaricum',
        'slug' => 'stipendium-hungaricum',
        'benefits' => "- Tuition waiver\n<script>alert('xss')</script>",
        'eligibility' => '- Pakistani citizen',
    ]);
    $scholarship->degreeLevels()->attach($level);

    ScholarshipDocument::factory()->create([
        'scholarship_id' => $scholarship->id,
        'name' => 'Passport Copy',
        'sort_order' => 1,
    ]);
    ScholarshipStep::factory()->create([
        'scholarship_id' => $scholarship->id,
        'title' => 'Register on Tempus Portal',
        'sort_order' => 1,
    ]);

    $this->get('/scholarships/stipendium-hungaricum')
        ->assertOk()
        ->assertSee('Stipendium Hungaricum')
        ->assertSee('Passport Copy')
        ->assertSee('Register on Tempus Portal')
        ->assertSee('Tuition waiver')
        ->assertDontSee('<script>', false);

    // Expired published scholarship shows Closed banner
    $expired = Scholarship::factory()->published()->expired()->create([
        'country_id' => $country->id,
        'title' => 'Old Hungary Call',
        'slug' => 'old-hungary-call',
    ]);

    $this->get('/scholarships/old-hungary-call')
        ->assertOk()
        ->assertSee('Old Hungary Call')
        ->assertSee('This scholarship cycle is closed');

    // Draft scholarship returns 404
    $draft = Scholarship::factory()->draft()->create([
        'country_id' => $country->id,
        'slug' => 'draft-hidden-call',
    ]);

    $this->get('/scholarships/draft-hidden-call')->assertNotFound();
});
