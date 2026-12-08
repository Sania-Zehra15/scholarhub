<?php

use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\FieldOfStudy;
use App\Models\Scholarship;
use App\Models\User;

test('admin can create, edit, verify, duplicate, and delete a scholarship with repeatable documents and steps', function () {
    $admin = User::factory()->admin()->create();
    $country = Country::factory()->create(['name' => 'Pakistan', 'slug' => 'pakistan']);
    $bachelors = DegreeLevel::factory()->create(['name' => "Bachelor's", 'slug' => 'bachelors']);
    $masters = DegreeLevel::factory()->create(['name' => "Master's", 'slug' => 'masters']);
    $cs = FieldOfStudy::factory()->create(['name' => 'Computer Science', 'slug' => 'computer-science']);

    $this->actingAs($admin);

    // Create with repeatable documents and steps
    $response = $this->post('/admin/scholarships', [
        'country_id' => $country->id,
        'type' => Scholarship::TYPE_NATIONAL,
        'title' => 'HEC Need-Based Scholarship',
        'provider' => 'Higher Education Commission',
        'funding_type' => Scholarship::FUNDING_FULL,
        'summary' => 'Covers tuition and monthly stipend for deserving students.',
        'benefits' => "- Tuition fee\n- Monthly stipend",
        'eligibility' => '- Pakistani citizen',
        'ielts_requirement' => Scholarship::IELTS_NOT_REQUIRED,
        'has_application_fee' => '0',
        'deadline_type' => Scholarship::DEADLINE_FIXED,
        'deadline' => now()->addMonths(2)->format('Y-m-d'),
        'official_url' => 'https://hec.gov.pk/scholarships',
        'status' => Scholarship::STATUS_PUBLISHED,
        'mark_verified' => '1',
        'degree_level_ids' => [$bachelors->id, $masters->id],
        'field_ids' => [$cs->id],
        'documents' => [
            ['name' => 'CNIC / B-Form', 'note' => 'Clear copy', 'is_required' => '1', 'sort_order' => 1],
            ['name' => 'Income Certificate', 'note' => 'Signed by magistrate', 'is_required' => '1', 'sort_order' => 2],
        ],
        'steps' => [
            ['title' => 'Download Form', 'description' => 'Get form from university FAO.', 'sort_order' => 1],
            ['title' => 'Submit Documents', 'description' => 'Attach attested copies.', 'sort_order' => 2],
        ],
    ]);

    $scholarship = Scholarship::where('slug', 'hec-need-based-scholarship')->firstOrFail();
    $response->assertRedirect(route('admin.scholarships.edit', $scholarship));

    expect($scholarship->verified_at)->not->toBeNull()
        ->and($scholarship->degreeLevels)->toHaveCount(2)
        ->and($scholarship->fieldsOfStudy)->toHaveCount(1)
        ->and($scholarship->documents)->toHaveCount(2)
        ->and($scholarship->steps)->toHaveCount(2);

    // Update to rolling deadline and replace steps/docs
    $this->put(route('admin.scholarships.update', $scholarship), [
        'country_id' => $country->id,
        'type' => Scholarship::TYPE_NATIONAL,
        'title' => 'HEC Need-Based Scholarship Updated',
        'slug' => 'hec-need-based-scholarship',
        'provider' => 'HEC',
        'funding_type' => Scholarship::FUNDING_FULL,
        'summary' => 'Updated summary.',
        'ielts_requirement' => Scholarship::IELTS_NOT_REQUIRED,
        'has_application_fee' => '0',
        'deadline_type' => Scholarship::DEADLINE_ROLLING,
        'official_url' => 'https://hec.gov.pk/scholarships',
        'status' => Scholarship::STATUS_PUBLISHED,
        'degree_level_ids' => [$bachelors->id],
        'documents' => [
            ['name' => 'CNIC', 'note' => null, 'is_required' => '1', 'sort_order' => 1],
        ],
        'steps' => [
            ['title' => 'Apply Online', 'description' => 'Use portal.', 'sort_order' => 1],
        ],
    ])->assertRedirect(route('admin.scholarships.edit', $scholarship));

    $scholarship->refresh();
    expect($scholarship->title)->toBe('HEC Need-Based Scholarship Updated')
        ->and($scholarship->deadline)->toBeNull()
        ->and($scholarship->deadline_type)->toBe(Scholarship::DEADLINE_ROLLING)
        ->and($scholarship->documents)->toHaveCount(1)
        ->and($scholarship->steps)->toHaveCount(1);

    // Duplicate for next cycle
    $dupResponse = $this->post(route('admin.scholarships.duplicate', $scholarship));
    $copy = Scholarship::where('id', '!=', $scholarship->id)->firstOrFail();
    $dupResponse->assertRedirect(route('admin.scholarships.edit', $copy));

    expect($copy->status)->toBe(Scholarship::STATUS_DRAFT)
        ->and($copy->verified_at)->toBeNull()
        ->and($copy->title)->toContain('(Next Cycle)')
        ->and($copy->degreeLevels)->toHaveCount(1)
        ->and($copy->documents)->toHaveCount(1)
        ->and($copy->steps)->toHaveCount(1);

    // Delete copy
    $this->delete(route('admin.scholarships.destroy', $copy))
        ->assertRedirect(route('admin.scholarships.index'));
    expect(Scholarship::find($copy->id))->toBeNull();
});

test('admin can update own password', function () {
    $admin = User::factory()->admin()->create(['password' => 'old-password']);

    $this->actingAs($admin)
        ->put('/admin/password', [
            'current_password' => 'old-password',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])
        ->assertRedirect('/admin/password')
        ->assertSessionHas('status');
});
