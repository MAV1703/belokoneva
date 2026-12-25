<?php

use App\Models\User;

test('guests are redirected to login on admin pages', function () {
    $this->get('/admin')->assertRedirect('/login');
    $this->get('/admin/orders')->assertRedirect('/login');
});

test('clients get 403 on admin pages', function () {
    $user = User::factory()->create(['status' => 'client']);

    $this->actingAs($user)->get('/admin')->assertForbidden();
    $this->actingAs($user)->get('/admin/orders')->assertForbidden();
});

test('admin can access admin pages', function () {
    $admin = User::factory()->create(['status' => 'admin']);

    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->actingAs($admin)->get('/admin/orders')->assertOk();
});
