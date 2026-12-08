<?php

use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\Scholarship;

test('national and international pages show only their respective open scholarships and support filters', function () {
    $pakistan = Country::factory()->create(['name' => 'Pakistan', 'slug' => 'pakistan']);
    $turkey = Country::factory()->create(['name' => 'Turkey', 'slug' => 'turkey']);
    $bachelors = DegreeLevel::factory()->create(['name' => "Bachelor's", 'slug' => 'bachelors']);

    $national = Scholarship::factory()->published()->national()->create([
        'country_id' => $pakistan->id,
        'title' => 'PEEF Merit Scholarship',
        'funding_type' => Scholarship::FUNDING_FULL,
    ]);
    $national->degreeLevels()->attach($bachelors);

    $international = Scholarship::factory()->published()->international()->create([
        'country_id' => $turkey->id,
        'title' => 'Turkiye Burslari',
        'funding_type' => Scholarship::FUNDING_FULL,
    ]);
    $international->degreeLevels()->attach($bachelors);

    Scholarship::factory()->draft()->national()->create([
        'country_id' => $pakistan->id,
        'title' => 'Draft National Award',
    ]);

    $this->get('/national')
        ->assertOk()
        ->assertSee('PEEF Merit Scholarship')
        ->assertDontSee('Turkiye Burslari')
        ->assertDontSee('Draft National Award');

    $this->get('/international')
        ->assertOk()
        ->assertSee('Turkiye Burslari')
        ->assertDontSee('PEEF Merit Scholarship');

    // Preset type cannot be overridden by ?type=national on /international
    $this->get('/international?type=national&level=bachelors')
        ->assertOk()
        ->assertSee('Turkiye Burslari')
        ->assertDontSee('PEEF Merit Scholarship');
});

test('deadlines page groups open fixed deadlines by month and lists rolling scholarships separately', function () {
    $country = Country::factory()->create();

    $earlyMonth = now()->addDays(10);
    $laterMonth = now()->addDays(50);

    Scholarship::factory()->published()->create([
        'country_id' => $country->id,
        'title' => 'Earlier Fixed Award',
        'deadline_type' => Scholarship::DEADLINE_FIXED,
        'deadline' => $earlyMonth->toDateString(),
    ]);

    Scholarship::factory()->published()->create([
        'country_id' => $country->id,
        'title' => 'Later Fixed Award',
        'deadline_type' => Scholarship::DEADLINE_FIXED,
        'deadline' => $laterMonth->toDateString(),
    ]);

    Scholarship::factory()->published()->rolling()->create([
        'country_id' => $country->id,
        'title' => 'Rolling University Fellowship',
    ]);

    Scholarship::factory()->published()->expired()->create([
        'country_id' => $country->id,
        'title' => 'Already Closed Award',
    ]);

    $this->get('/deadlines')
        ->assertOk()
        ->assertSeeInOrder(['Earlier Fixed Award', 'Later Fixed Award', 'Rolling &amp; Varies by University', 'Rolling University Fellowship'], false)
        ->assertSee($earlyMonth->format('F Y'))
        ->assertDontSee('Already Closed Award');
});

test('how to apply page and degree level guidance pages render properly', function () {
    $country = Country::factory()->create();
    $phd = DegreeLevel::factory()->create([
        'name' => 'PhD',
        'slug' => 'phd',
        'guidance' => 'Contact potential supervisors with a focused research proposal.',
    ]);
    $masters = DegreeLevel::factory()->create([
        'name' => "Master's",
        'slug' => 'masters',
    ]);

    $phdAward = Scholarship::factory()->published()->create([
        'country_id' => $country->id,
        'title' => 'DAAD Doctoral Grant',
    ]);
    $phdAward->degreeLevels()->attach($phd);

    $mastersAward = Scholarship::factory()->published()->create([
        'country_id' => $country->id,
        'title' => 'Masters Only Award',
    ]);
    $mastersAward->degreeLevels()->attach($masters);

    $this->get('/how-to-apply')
        ->assertOk()
        ->assertSee('Check eligibility')
        ->assertSee('Accept the offer and apply for the visa, if studying abroad')
        ->assertSee('PhD');

    $this->get('/levels/phd')
        ->assertOk()
        ->assertSee('PhD Scholarships & Guidance')
        ->assertSee('Contact potential supervisors with a focused research proposal.')
        ->assertSee('DAAD Doctoral Grant')
        ->assertDontSee('Masters Only Award');
});
