<?php

use App\Models\Article;
use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\FieldOfStudy;
use App\Models\Scholarship;
use App\Models\ScholarshipDocument;
use App\Models\ScholarshipStep;
use App\Models\User;

test('each scholarship filter works individually and pagination preserves query parameters', function () {
    $pakistan = Country::factory()->create(['name' => 'Pakistan', 'slug' => 'pakistan']);
    $italy = Country::factory()->create(['name' => 'Italy', 'slug' => 'italy']);
    $bachelors = DegreeLevel::factory()->create(['name' => "Bachelor's", 'slug' => 'bachelors']);
    $phd = DegreeLevel::factory()->create(['name' => 'PhD', 'slug' => 'phd']);
    $engineering = FieldOfStudy::factory()->create(['name' => 'Engineering', 'slug' => 'engineering']);

    $target = Scholarship::factory()->published()->international()->create([
        'country_id' => $italy->id,
        'title' => 'Alpha MAECI Grant',
        'provider' => 'Italian Ministry',
        'funding_type' => Scholarship::FUNDING_FULL,
        'ielts_requirement' => Scholarship::IELTS_WAIVED_EPC,
        'has_application_fee' => false,
        'deadline' => now()->addDays(20)->toDateString(),
    ]);
    $target->degreeLevels()->attach($bachelors);
    $target->fieldsOfStudy()->attach($engineering);

    $other = Scholarship::factory()->published()->national()->create([
        'country_id' => $pakistan->id,
        'title' => 'Zeta Local Bursary',
        'provider' => 'Provincial Fund',
        'funding_type' => Scholarship::FUNDING_PARTIAL,
        'ielts_requirement' => Scholarship::IELTS_REQUIRED,
        'has_application_fee' => true,
        'deadline' => now()->addDays(40)->toDateString(),
    ]);
    $other->degreeLevels()->attach($phd);

    // Individual filter checks
    $this->get('/scholarships?type=international')->assertOk()->assertSee('Alpha MAECI Grant')->assertDontSee('Zeta Local Bursary');
    $this->get('/scholarships?country=italy')->assertOk()->assertSee('Alpha MAECI Grant')->assertDontSee('Zeta Local Bursary');
    $this->get('/scholarships?level=bachelors')->assertOk()->assertSee('Alpha MAECI Grant')->assertDontSee('Zeta Local Bursary');
    $this->get('/scholarships?field=engineering')->assertOk()->assertSee('Alpha MAECI Grant')->assertDontSee('Zeta Local Bursary');
    $this->get('/scholarships?funding=fully_funded')->assertOk()->assertSee('Alpha MAECI Grant')->assertDontSee('Zeta Local Bursary');
    $this->get('/scholarships?ielts=waived_epc')->assertOk()->assertSee('Alpha MAECI Grant')->assertDontSee('Zeta Local Bursary');
    $this->get('/scholarships?fee=free')->assertOk()->assertSee('Alpha MAECI Grant')->assertDontSee('Zeta Local Bursary');
    $this->get('/scholarships?q=Italian')->assertOk()->assertSee('Alpha MAECI Grant')->assertDontSee('Zeta Local Bursary');

    // Sorting check
    $this->get('/scholarships?sort=title')->assertOk()->assertSeeInOrder(['Alpha MAECI Grant', 'Zeta Local Bursary']);

    // Pagination preserves query string across pages
    Scholarship::factory()->published()->international()->count(13)->create([
        'country_id' => $italy->id,
    ]);

    $this->get('/scholarships?type=international&sort=title')
        ->assertOk()
        ->assertSee('type=international', false)
        ->assertSee('page=2', false);
});

test('all admin routes reject guests and non-admin users', function () {
    $country = Country::factory()->create();
    $scholarship = Scholarship::factory()->create(['country_id' => $country->id]);

    $protectedGets = [
        '/admin',
        '/admin/password',
        '/admin/countries',
        '/admin/degree-levels',
        '/admin/fields-of-study',
        '/admin/scholarships',
        '/admin/articles',
        '/admin/submissions',
        '/admin/messages',
        '/admin/verification',
    ];

    foreach ($protectedGets as $uri) {
        $this->get($uri)->assertRedirect('/admin/login');
    }

    $nonAdmin = User::factory()->create(['is_admin' => false]);
    $this->actingAs($nonAdmin);

    foreach ($protectedGets as $uri) {
        $this->get($uri)->assertForbidden();
    }

    $this->post("/admin/scholarships/{$scholarship->slug}/duplicate")->assertForbidden();
    $this->post("/admin/scholarships/{$scholarship->slug}/verify")->assertForbidden();
});

test('public submission and contact endpoints enforce rate limits', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post('/submit', [
            'name' => 'Student '.$i,
            'email' => "student{$i}@example.com",
            'title' => 'Scholarship '.$i,
            'url' => 'https://example.org/award-'.$i,
        ])->assertRedirect('/submit');
    }

    $this->post('/submit', [
        'name' => 'Student 6',
        'email' => 'student6@example.com',
        'title' => 'Scholarship 6',
        'url' => 'https://example.org/award-6',
    ])->assertStatus(429);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/contact', [
            'name' => 'Visitor '.$i,
            'email' => "visitor{$i}@example.com",
            'subject' => 'Question '.$i,
            'message' => 'Hello '.$i,
        ])->assertRedirect('/contact');
    }

    $this->post('/contact', [
        'name' => 'Visitor 6',
        'email' => 'visitor6@example.com',
        'subject' => 'Question 6',
        'message' => 'Hello 6',
    ])->assertStatus(429);
});

test('all public and admin pages render with populated relationships and no N+1 lazy loading', function () {
    $admin = User::factory()->admin()->create();
    $country = Country::factory()->create(['is_active' => true]);
    $level = DegreeLevel::factory()->create();
    $field = FieldOfStudy::factory()->create();

    $scholarship = Scholarship::factory()->published()->create(['country_id' => $country->id]);
    $scholarship->degreeLevels()->attach($level);
    $scholarship->fieldsOfStudy()->attach($field);
    ScholarshipDocument::factory()->count(2)->create(['scholarship_id' => $scholarship->id]);
    ScholarshipStep::factory()->count(2)->create(['scholarship_id' => $scholarship->id]);

    $article = Article::factory()->create([
        'type' => Article::TYPE_GUIDE,
        'published_at' => now()->subDay(),
    ]);

    $publicUrls = [
        '/',
        '/scholarships',
        '/national',
        '/international',
        "/scholarships/{$scholarship->slug}",
        '/deadlines',
        '/how-to-apply',
        "/levels/{$level->slug}",
        '/countries',
        "/countries/{$country->slug}",
        '/library/guide',
        "/library/guide/{$article->slug}",
        '/submit',
        '/about',
        '/contact',
        '/privacy',
        '/terms',
        '/sitemap.xml',
    ];

    foreach ($publicUrls as $url) {
        $this->get($url)->assertOk();
    }

    $this->actingAs($admin);
    foreach (['/admin', '/admin/scholarships', '/admin/verification', '/admin/countries'] as $adminUrl) {
        $this->get($adminUrl)->assertOk();
    }
});
