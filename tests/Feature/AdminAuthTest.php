<?php

use App\Models\User;

test('admin login page loads and public registration does not exist', function () {
    $this->get('/admin/login')->assertOk();
    $this->get('/register')->assertNotFound();
    $this->post('/register')->assertNotFound();
});

test('guests are redirected to admin login when accessing admin dashboard', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

test('non-admin users cannot log into admin or open admin pages', function () {
    $user = User::factory()->create([
        'is_admin' => false,
        'password' => 'secret-pass',
    ]);

    $this->post('/admin/login', [
        'email' => $user->email,
        'password' => 'secret-pass',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    $this->actingAs($user)
        ->get('/admin')
        ->assertForbidden();
});

test('admin can log in, view dashboard, and log out', function () {
    $admin = User::factory()->admin()->create([
        'password' => 'admin-secret',
    ]);

    $this->post('/admin/login', [
        'email' => $admin->email,
        'password' => 'admin-secret',
    ])->assertRedirect('/admin');

    $this->assertAuthenticatedAs($admin);

    $this->get('/admin')
        ->assertOk()
        ->assertSee('Dashboard');

    $this->post('/admin/logout')->assertRedirect('/admin/login');

    $this->assertGuest();
});
