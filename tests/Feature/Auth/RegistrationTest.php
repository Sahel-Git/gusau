<?php

use Livewire\Volt\Volt;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = Volt::test('auth.register')
        ->set('first_name', 'Musa')
        ->set('last_name', 'Bello')
        ->set('email', 'musa@example.com')
        ->set('phone_number', '08031234567')
        ->set('state', 'Sokoto')
        ->set('lga', 'Sokoto North')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->set('terms', true)
        ->call('register');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});