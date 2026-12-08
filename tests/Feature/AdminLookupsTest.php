<?php

use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\FieldOfStudy;
use App\Models\Scholarship;
use App\Models\User;

test('visitors and non-admins cannot access admin lookup or scholarship routes', function () {
    $this->get('/admin/countries')->assertRedirect('/admin/login');
    $this->get('/admin/scholarships')->assertRedirect('/admin/login');

    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)->get('/admin/countries')->assertForbidden();
    $this->actingAs($user)->get('/admin/degree-levels')->assertForbidden();
    $this->actingAs($user)->get('/admin/fields-of-study')->assertForbidden();
    $this->actingAs($user)->get('/admin/scholarships')->assertForbidden();
});

test('admin can create, update, and delete countries, degree levels, and fields of study', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    // Countries
    $this->post('/admin/countries', [
        'name' => 'Norway',
        'code' => 'no',
        'flag' => '🇳🇴',
        'overview' => 'Free tuition at public universities.',
        'is_active' => '1',
    ])->assertRedirect('/admin/countries');

    $country = Country::where('slug', 'norway')->firstOrFail();
    expect($country->code)->toBe('NO');

    $this->put("/admin/countries/{$country->slug}", [
        'name' => 'Norway',
        'slug' => 'norway',
        'code' => 'NO',
        'is_active' => '0',
    ])->assertRedirect('/admin/countries');

    expect($country->fresh()->is_active)->toBeFalse();

    $this->delete("/admin/countries/{$country->slug}")->assertRedirect('/admin/countries');
    expect(Country::where('slug', 'norway')->exists())->toBeFalse();

    // Degree levels
    $this->post('/admin/degree-levels', [
        'name' => 'Postdoc',
        'sort_order' => 6,
        'guidance' => 'Postdoctoral fellowship guidance.',
    ])->assertRedirect('/admin/degree-levels');

    $level = DegreeLevel::where('slug', 'postdoc')->firstOrFail();
    $this->put("/admin/degree-levels/{$level->slug}", [
        'name' => 'Postdoctoral',
        'slug' => 'postdoc',
        'sort_order' => 7,
    ])->assertRedirect('/admin/degree-levels');

    expect($level->fresh()->name)->toBe('Postdoctoral');
    $this->delete("/admin/degree-levels/{$level->slug}")->assertRedirect('/admin/degree-levels');

    // Fields of study
    $this->post('/admin/fields-of-study', ['name' => 'Data Science'])
        ->assertRedirect('/admin/fields-of-study');

    $field = FieldOfStudy::where('slug', 'data-science')->firstOrFail();
    $this->put("/admin/fields-of-study/{$field->slug}", ['name' => 'AI & Data Science', 'slug' => 'data-science'])
        ->assertRedirect('/admin/fields-of-study');

    expect($field->fresh()->name)->toBe('AI & Data Science');
    $this->delete("/admin/fields-of-study/{$field->slug}")->assertRedirect('/admin/fields-of-study');
});

test('country with attached scholarship cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $country = Country::factory()->create();
    Scholarship::factory()->create(['country_id' => $country->id]);

    $this->actingAs($admin)
        ->delete("/admin/countries/{$country->slug}")
        ->assertSessionHas('error');

    expect(Country::find($country->id))->not->toBeNull();
});
