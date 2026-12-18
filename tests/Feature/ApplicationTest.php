<?php

use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests cannot apply or cancel applications', function () {
    $item = Item::factory()->create();

    $this->post(route('items.apply', $item))->assertRedirect(route('login'));
    $this->delete(route('items.cancel', $item))->assertRedirect(route('login'));
});

test('authenticated users can apply to a published future item', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['capacity' => 10]);

    $this->actingAs($user)
        ->from(route('items.show', $item))
        ->post(route('items.apply', $item))
        ->assertRedirect(route('items.show', $item));

    $this->assertDatabaseHas('applications', [
        'user_id' => $user->id,
        'item_id' => $item->id,
        'status' => Application::STATUS_ACTIVE,
    ]);
});

test('users cannot apply to draft or archived items', function () {
    $user = User::factory()->create();
    $draft = Item::factory()->draft()->create();
    $archived = Item::factory()->archived()->create();

    foreach ([$draft, $archived] as $item) {
        $this->actingAs($user)
            ->post(route('items.apply', $item))
            ->assertSessionHasErrors('application');

        expect(Application::query()->where('item_id', $item->id)->exists())->toBeFalse();
    }
});

test('users cannot apply to an item that has already started', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create([
        'starts_at' => now()->subHour(),
        'ends_at' => now()->addHour(),
    ]);

    $this->actingAs($user)
        ->post(route('items.apply', $item))
        ->assertSessionHasErrors('application');

    expect(Application::query()->count())->toBe(0);
});

test('users cannot apply when all seats are taken', function () {
    $item = Item::factory()->create(['capacity' => 1]);
    Application::factory()->create(['item_id' => $item->id]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('items.apply', $item))
        ->assertSessionHasErrors('application');

    expect(Application::query()->where('user_id', $user->id)->exists())->toBeFalse();
});

test('repeated application submits keep a single active record', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['capacity' => 5]);

    $this->actingAs($user)->post(route('items.apply', $item))->assertRedirect();
    $this->actingAs($user)->post(route('items.apply', $item))->assertRedirect();

    expect(
        Application::query()
            ->where('user_id', $user->id)
            ->where('item_id', $item->id)
            ->count(),
    )->toBe(1);
});

test('a cancelled application is reactivated instead of duplicated', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['capacity' => 5]);

    $application = Application::factory()->cancelled()->create([
        'user_id' => $user->id,
        'item_id' => $item->id,
    ]);

    $this->actingAs($user)
        ->post(route('items.apply', $item))
        ->assertRedirect();

    expect(Application::query()->count())->toBe(1);
    expect($application->fresh()->status)->toBe(Application::STATUS_ACTIVE);
});

test('users can cancel their own active application', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create();
    $application = Application::factory()->create([
        'user_id' => $user->id,
        'item_id' => $item->id,
    ]);

    $this->actingAs($user)
        ->delete(route('items.cancel', $item))
        ->assertRedirect();

    expect($application->fresh()->status)->toBe(Application::STATUS_CANCELLED);
});

test('cancelling without an active application returns a validation error', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create();

    $this->actingAs($user)
        ->delete(route('items.cancel', $item))
        ->assertSessionHasErrors('application');
});

test('account page shows only the authenticated users applications', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $ownItem = Item::factory()->create(['title' => 'Моя подія']);
    $otherItem = Item::factory()->create(['title' => 'Чужа подія']);

    Application::factory()->create([
        'user_id' => $user->id,
        'item_id' => $ownItem->id,
        'status' => Application::STATUS_ACTIVE,
    ]);
    Application::factory()->create([
        'user_id' => $otherUser->id,
        'item_id' => $otherItem->id,
    ]);

    $this->actingAs($user)
        ->get(route('account'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Account')
            ->has('applications', 1)
            ->where('applications.0.item_id', $ownItem->id)
            ->where('applications.0.item_title', 'Моя подія')
            ->where('applications.0.status', Application::STATUS_ACTIVE)
            ->where('applications.0.status_label', 'Активна')
        );
});
