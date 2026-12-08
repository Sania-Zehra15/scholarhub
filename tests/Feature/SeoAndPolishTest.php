<?php

use App\Models\Article;
use App\Models\Country;
use App\Models\Scholarship;
use Database\Seeders\DatabaseSeeder;

test('pages include canonical and open graph meta tags', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<link rel="canonical"', false)
        ->assertSee('property="og:image"', false)
        ->assertSee('images/og-scholarhub.png', false)
        ->assertSee('name="twitter:card"', false);
});

test('sitemap xml lists published content and excludes drafts and inactive countries', function () {
    $activeCountry = Country::factory()->create(['slug' => 'pakistan', 'is_active' => true]);
    $inactiveCountry = Country::factory()->create(['slug' => 'inactive-country', 'is_active' => false]);

    Scholarship::factory()->published()->create([
        'country_id' => $activeCountry->id,
        'slug' => 'published-award',
    ]);
    Scholarship::factory()->draft()->create([
        'country_id' => $activeCountry->id,
        'slug' => 'secret-draft-award',
    ]);

    Article::factory()->create([
        'type' => Article::TYPE_GUIDE,
        'slug' => 'public-guide',
        'published_at' => now()->subDay(),
    ]);
    Article::factory()->create([
        'type' => Article::TYPE_GUIDE,
        'slug' => 'unpublished-guide',
        'published_at' => null,
    ]);

    $response = $this->get('/sitemap.xml');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('/scholarships/published-award')
        ->assertSee('/countries/pakistan')
        ->assertSee('/library/guide/public-guide')
        ->assertDontSee('secret-draft-award')
        ->assertDontSee('inactive-country')
        ->assertDontSee('unpublished-guide');
});

test('custom 404 page renders cleanly for unknown routes', function () {
    $this->get('/non-existent-scholarship-page-xyz')
        ->assertNotFound()
        ->assertSee('Page not found')
        ->assertSee('Back to Home');
});

test('database seeder includes starter library content and keeps flagship scholarship stubs as drafts', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Article::published()->ofType(Article::TYPE_GUIDE)->count())->toBe(4)
        ->and(Article::published()->ofType(Article::TYPE_SAMPLE)->count())->toBe(5)
        ->and(Scholarship::where('status', Scholarship::STATUS_DRAFT)->count())->toBeGreaterThanOrEqual(5)
        ->and(Scholarship::published()->count())->toBe(0);
});
