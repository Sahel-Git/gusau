<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get('/dashboard');
    $response->assertRedirect('/login');
});

test('authenticated users are redirected from legacy dashboard to active workspace', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get('/dashboard');
    $response->assertRedirect('/user/dashboard');
});

test('authenticated user can access marketplace dashboard and render content', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get('/user/dashboard');
    $response->assertStatus(200);
    $response->assertSee('Marketplace Workspace');
    $response->assertSee('Request Quote');
    $response->assertSee('Browse Products');
});