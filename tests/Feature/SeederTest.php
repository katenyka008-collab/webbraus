<?php

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('database seeder creates demo users, catalog items and applications', function () {
    $this->seed();

    $admin = User::query()->where('email', 'admin@example.com')->first();

    expect($admin)->not->toBeNull();
    expect($admin->role)->toBe(User::ROLE_ADMIN);
    expect(Hash::check('password', $admin->password))->toBeTrue();

    $unverified = User::query()->where('email', 'testuser2026@example.com')->first();

    expect($unverified)->not->toBeNull();
    expect($unverified->role)->toBe(User::ROLE_USER);
    expect($unverified->hasVerifiedEmail())->toBeFalse();

    expect(Category::query()->count())->toBeGreaterThanOrEqual(5);
    expect(Item::query()->count())->toBeGreaterThanOrEqual(16);
    expect(Item::query()->where('status', Item::STATUS_PUBLISHED)->count())->toBeGreaterThanOrEqual(12);
    expect(Item::query()->where('status', Item::STATUS_DRAFT)->count())->toBeGreaterThanOrEqual(2);
    expect(Item::query()->where('status', Item::STATUS_ARCHIVED)->count())->toBeGreaterThanOrEqual(2);
    expect(Item::query()->published()->upcoming()->count())->toBeGreaterThanOrEqual(3);

    expect(Application::query()->where('status', Application::STATUS_ACTIVE)->count())->toBeGreaterThanOrEqual(10);
    expect(Application::query()->where('status', Application::STATUS_CANCELLED)->count())->toBeGreaterThanOrEqual(2);
    expect(
        Application::query()
            ->where('user_id', $unverified->id)
            ->where('status', Application::STATUS_ACTIVE)
            ->count(),
    )->toBeGreaterThanOrEqual(2);

    $fullyBookedItem = Item::query()
        ->where('status', Item::STATUS_PUBLISHED)
        ->withCount('activeApplications')
        ->get()
        ->first(fn (Item $item): bool => $item->capacity === $item->active_applications_count);

    expect($fullyBookedItem)->not->toBeNull();
});
