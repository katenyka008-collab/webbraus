<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $this->get(route('admin.users.index'))->assertRedirect(route('login'));
});

test('regular users cannot access the admin panel', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.users.index'))
        ->assertForbidden();
});

test('admins can visit the admin panel', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Users')
            ->has('users')
            ->has('stats.total')
            ->has('stats.admins'));
});

test('unverified admins can visit the admin panel without email verification', function () {
    $admin = User::factory()->admin()->unverified()->create();

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk();
});

test('admins can promote and demote other users', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $user), ['role' => User::ROLE_ADMIN])
        ->assertRedirect();

    expect($user->fresh()->role)->toBe(User::ROLE_ADMIN);

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $user), ['role' => User::ROLE_USER])
        ->assertRedirect();

    expect($user->fresh()->role)->toBe(User::ROLE_USER);
});

test('admins cannot demote themselves', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $admin), ['role' => User::ROLE_USER])
        ->assertSessionHasErrors('role');

    expect($admin->fresh()->role)->toBe(User::ROLE_ADMIN);
});

test('admins can delete other users but not themselves', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $user))
        ->assertRedirect();

    $this->assertModelMissing($user);

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $admin))
        ->assertSessionHasErrors('user');

    $this->assertModelExists($admin);
});
