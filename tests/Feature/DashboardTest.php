<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users are redirected from the dashboard to their account', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('account'));
});

test('authenticated users can visit their account', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(route('account'))->assertOk();
});

test('unverified users can visit their account without email verification', function () {
    $user = User::factory()->unverified()->create();
    $this->actingAs($user);

    $this->get(route('account'))->assertOk();
});
