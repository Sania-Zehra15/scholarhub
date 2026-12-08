<?php

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Country;
use App\Models\Scholarship;
use App\Models\Submission;
use App\Models\User;

test('country guides render active country guide content and open scholarships', function () {
    $germany = Country::factory()->create([
        'name' => 'Germany',
        'slug' => 'germany',
        'study_system' => 'Public universities with low tuition fees.',
        'visa_info' => 'Blocked account required for student visa.',
        'is_active' => true,
    ]);

    $hidden = Country::factory()->create(['name' => 'Hidden Land', 'slug' => 'hidden-land', 'is_active' => false]);

    Scholarship::factory()->published()->create([
        'country_id' => $germany->id,
        'title' => 'DAAD Study Scholarship',
    ]);

    $this->get('/countries')
        ->assertOk()
        ->assertSee('Germany')
        ->assertDontSee('Hidden Land');

    $this->get('/countries/germany')
        ->assertOk()
        ->assertSee('Study in Germany')
        ->assertSee('Blocked account required for student visa.')
        ->assertSee('DAAD Study Scholarship');

    $this->get('/countries/hidden-land')->assertNotFound();
});

test('library serves published guides, articles, and sample letters with sanitized markdown', function () {
    Article::factory()->create([
        'type' => Article::TYPE_GUIDE,
        'title' => 'How to Attest Documents via HEC',
        'slug' => 'hec-attestation-guide',
        'body' => "## Step 1\nPrepare originals.\n<script>alert(1)</script>",
        'published_at' => now()->subDay(),
    ]);

    Article::factory()->create([
        'type' => Article::TYPE_SAMPLE,
        'title' => 'Sample Statement of Purpose',
        'slug' => 'sample-sop',
        'published_at' => now()->subDay(),
    ]);

    Article::factory()->create([
        'type' => Article::TYPE_GUIDE,
        'title' => 'Unpublished Draft Guide',
        'slug' => 'draft-guide',
        'published_at' => null,
    ]);

    $this->get('/library/guide')
        ->assertOk()
        ->assertSee('How to Attest Documents via HEC')
        ->assertDontSee('Unpublished Draft Guide')
        ->assertDontSee('Sample Statement of Purpose');

    $this->get('/library/guide/hec-attestation-guide')
        ->assertOk()
        ->assertSee('Prepare originals.')
        ->assertDontSee('<script>', false);

    $this->get('/library/guide/draft-guide')->assertNotFound();
    $this->get('/library/sample/hec-attestation-guide')->assertNotFound();
    $this->get('/library/invalid')->assertNotFound();
});

test('public submit and contact forms validate, block honeypot spam, and reach admin', function () {
    // Honeypot catches spam bot
    $this->post('/submit', [
        'name' => 'Bot',
        'email' => 'bot@example.com',
        'title' => 'Spam Grant',
        'url' => 'https://example.com',
        'website' => 'http://spam.example.com',
    ])->assertSessionHasErrors('website');

    expect(Submission::count())->toBe(0);

    // Valid submission
    $this->post('/submit', [
        'name' => 'Ayesha Khan',
        'email' => 'ayesha@example.com',
        'title' => 'Fulbright Pakistan 2027',
        'url' => 'https://usefp.org/fulbright',
        'details' => 'Covers full tuition and living costs.',
    ])->assertRedirect('/submit')->assertSessionHas('status');

    // Valid contact message
    $this->post('/contact', [
        'name' => 'Bilal Ahmed',
        'email' => 'bilal@example.com',
        'subject' => 'Deadline update',
        'message' => 'Please check the HEC link.',
    ])->assertRedirect('/contact')->assertSessionHas('status');

    // Static pages
    $this->get('/about')->assertOk();
    $this->get('/privacy')->assertOk();
    $this->get('/terms')->assertOk();

    // Admin reviews submission and reads contact message
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $submission = Submission::firstOrFail();
    $this->get('/admin/submissions')->assertOk()->assertSee('Fulbright Pakistan 2027');
    $this->put("/admin/submissions/{$submission->id}", [
        'status' => Submission::STATUS_APPROVED,
        'admin_notes' => 'Verified on USEFP site.',
    ])->assertRedirect("/admin/submissions/{$submission->id}");

    expect($submission->fresh()->status)->toBe(Submission::STATUS_APPROVED);

    $message = ContactMessage::firstOrFail();
    expect($message->is_read)->toBeFalse();
    $this->get("/admin/messages/{$message->id}")->assertOk()->assertSee('Please check the HEC link.');
    expect($message->fresh()->is_read)->toBeTrue();
});

test('admin content CRUD and verification queue work properly', function () {
    $admin = User::factory()->admin()->create();
    $country = Country::factory()->create();

    $stale = Scholarship::factory()->published()->staleVerification()->create([
        'country_id' => $country->id,
        'title' => 'Needs 60-Day Check',
    ]);
    $fresh = Scholarship::factory()->published()->create([
        'country_id' => $country->id,
        'title' => 'Recently Verified Award',
        'verified_at' => now(),
    ]);

    $this->actingAs($admin);

    // Verification queue shows stale/expired only
    $this->get('/admin/verification')
        ->assertOk()
        ->assertSee('Needs 60-Day Check')
        ->assertDontSee('Recently Verified Award');

    $this->post("/admin/scholarships/{$stale->slug}/verify")->assertRedirect();
    expect($stale->fresh()->verified_at->isToday())->toBeTrue();

    // Articles CRUD
    $this->post('/admin/articles', [
        'type' => Article::TYPE_ARTICLE,
        'title' => 'Avoiding Scholarship Scams',
        'body' => 'Never pay agents.',
        'publish_now' => '1',
    ])->assertRedirect();

    $article = Article::where('slug', 'avoiding-scholarship-scams')->firstOrFail();
    expect($article->published_at)->not->toBeNull();
});
