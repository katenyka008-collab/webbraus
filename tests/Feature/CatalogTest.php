<?php

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('homepage shows only upcoming published items', function () {
    $soon = Item::factory()->create([
        'starts_at' => now()->addDays(2),
        'ends_at' => now()->addDays(2)->addHours(2),
    ]);

    $later = Item::factory()->create([
        'starts_at' => now()->addDays(5),
        'ends_at' => now()->addDays(5)->addHours(2),
    ]);

    Item::factory()->draft()->create([
        'starts_at' => now()->addDay(),
        'ends_at' => now()->addDay()->addHours(2),
    ]);

    Item::factory()->archived()->create([
        'starts_at' => now()->addDays(3),
        'ends_at' => now()->addDays(3)->addHours(2),
    ]);

    Item::factory()->past()->create();

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('upcomingItems', 2)
            ->where('upcomingItems.0.id', $soon->id)
            ->where('upcomingItems.1.id', $later->id)
        );
});

test('catalog shows only published items and paginates nine per page', function () {
    Item::factory()->count(10)->create();
    Item::factory()->draft()->create();
    Item::factory()->archived()->create();

    $this->get(route('items.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('items/Index')
            ->has('items.data', 9)
            ->where('items.total', 10)
            ->has('categories')
            ->where('filters.search', '')
            ->where('filters.category_id', null)
            ->where('filters.date_from', null)
            ->where('filters.date_to', null)
        );

    $this->get(route('items.index', ['page' => 2]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('items/Index')
            ->has('items.data', 1)
            ->where('items.current_page', 2)
        );
});

test('catalog filters by search across title and description combined with category and dates', function () {
    $category = Category::factory()->create();
    $otherCategory = Category::factory()->create();

    $titleMatch = Item::factory()->create([
        'title' => 'Chrome DevTools практикум',
        'description' => 'Практична подія для розробників про інструменти.',
        'category_id' => $category->id,
        'starts_at' => now()->addDays(5)->setTime(18, 0),
        'ends_at' => now()->addDays(5)->setTime(20, 0),
    ]);

    $descriptionMatch = Item::factory()->create([
        'title' => 'Інструменти розробника',
        'description' => 'Огляд можливостей Chrome DevTools для командної роботи.',
        'category_id' => $category->id,
        'starts_at' => now()->addDays(6)->setTime(18, 0),
        'ends_at' => now()->addDays(6)->setTime(20, 0),
    ]);

    Item::factory()->create([
        'title' => 'Chrome DevTools поза межами діапазону',
        'description' => 'Опис події для перевірки фільтра дат.',
        'category_id' => $category->id,
        'starts_at' => now()->addDays(20)->setTime(18, 0),
        'ends_at' => now()->addDays(20)->setTime(20, 0),
    ]);

    Item::factory()->create([
        'title' => 'Chrome DevTools в іншій категорії',
        'description' => 'Опис події для перевірки фільтра категорії.',
        'category_id' => $otherCategory->id,
        'starts_at' => now()->addDays(5)->setTime(18, 0),
        'ends_at' => now()->addDays(5)->setTime(20, 0),
    ]);

    $this->get(route('items.index', [
        'search' => 'Chrome',
        'category_id' => $category->id,
        'date_from' => now()->addDays(4)->toDateString(),
        'date_to' => now()->addDays(7)->toDateString(),
    ]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('items/Index')
            ->where('items.total', 2)
            ->where('items.data.0.id', $titleMatch->id)
            ->where('items.data.1.id', $descriptionMatch->id)
            ->where('filters.search', 'Chrome')
            ->where('filters.category_id', $category->id)
        );
});

test('catalog keeps query string in pagination links', function () {
    $category = Category::factory()->create();
    Item::factory()->count(10)->create(['category_id' => $category->id]);

    $this->get(route('items.index', ['category_id' => $category->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('items.total', 10)
            ->where(
                'items.next_page_url',
                fn (string $url): bool => str_contains(
                    $url,
                    'category_id='.$category->id,
                ),
            )
        );
});

test('catalog shows item details with capacity and free seats', function () {
    $item = Item::factory()->create(['capacity' => 10]);
    $user = User::factory()->create();
    Application::factory()->count(3)->create(['item_id' => $item->id]);

    $this->get(route('items.show', $item))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('items/Show')
            ->where('item.id', $item->id)
            ->where('item.capacity', 10)
            ->where('item.active_applications_count', 3)
            ->where('item.available_spots', 7)
            ->where('hasActiveApplication', false)
            ->where('canApply', false)
        );

    $this->actingAs($user)
        ->get(route('items.show', $item))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('hasActiveApplication', false)
            ->where('canApply', true)
        );
});

test('item detail returns 404 for unpublished or missing items', function () {
    $draft = Item::factory()->draft()->create();
    $archived = Item::factory()->archived()->create();

    $this->get(route('items.show', $draft))->assertNotFound();
    $this->get(route('items.show', $archived))->assertNotFound();
    $this->get('/items/999999')->assertNotFound();
});
