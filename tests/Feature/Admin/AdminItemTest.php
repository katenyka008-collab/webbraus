<?php

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected and regular users are forbidden from admin item routes', function () {
    $item = Item::factory()->create();

    $this->get(route('admin.items.index'))->assertRedirect(route('login'));

    $user = User::factory()->create();

    $this->actingAs($user)->get(route('admin.items.index'))->assertForbidden();
    $this->actingAs($user)->get(route('admin.items.create'))->assertForbidden();
    $this->actingAs($user)->post(route('admin.items.store'), [])->assertForbidden();
    $this->actingAs($user)->get(route('admin.items.edit', $item))->assertForbidden();
    $this->actingAs($user)->put(route('admin.items.update', $item), [])->assertForbidden();
    $this->actingAs($user)->delete(route('admin.items.destroy', $item))->assertForbidden();
    $this->actingAs($user)->get(route('admin.items.applications', $item))->assertForbidden();
    $this->actingAs($user)->get(route('admin.statistics'))->assertForbidden();
});

test('admin can view the items list with pagination data', function () {
    $admin = User::factory()->admin()->create();
    Item::factory()->count(3)->create();

    $this->actingAs($admin)
        ->get(route('admin.items.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/items/Index')
            ->has('items.data', 3)
            ->where('items.total', 3)
        );
});

test('admin can create an item with an uploaded image', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $startsAt = now()->addDays(5)->setTime(18, 0);

    $response = $this->actingAs($admin)->post(route('admin.items.store'), [
        'title' => 'Практичний воркшоп із браузерів',
        'description' => 'Опис нового воркшопу, який містить понад двадцять символів.',
        'category_id' => $category->id,
        'starts_at' => $startsAt->format('Y-m-d\TH:i'),
        'ends_at' => $startsAt->copy()->addHours(2)->format('Y-m-d\TH:i'),
        'capacity' => 20,
        'status' => Item::STATUS_PUBLISHED,
        'image' => UploadedFile::fake()->image('cover.jpg', 600, 400),
    ]);

    $response->assertRedirect(route('admin.items.index'));

    $item = Item::query()->firstOrFail();

    expect($item->title)->toBe('Практичний воркшоп із браузерів');
    expect($item->created_by)->toBe($admin->id);
    expect($item->image_path)->not->toBeNull();
    expect($item->image_path)->toStartWith('items/');
    Storage::disk('public')->assertExists($item->image_path);
});

test('admin item validation returns Ukrainian error messages', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.items.store'), [])
        ->assertSessionHasErrors([
            'title' => 'Вкажіть назву об’єкта.',
            'description' => 'Додайте опис об’єкта.',
            'category_id' => 'Оберіть категорію.',
            'starts_at' => 'Вкажіть дату й час початку.',
            'ends_at' => 'Вкажіть дату й час завершення.',
            'capacity' => 'Вкажіть кількість місць.',
            'status' => 'Оберіть статус.',
        ]);

    $category = Category::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.items.store'), [
            'title' => 'Коротка назва події',
            'description' => 'Достатньо довгий опис події для проходження перевірки.',
            'category_id' => $category->id,
            'starts_at' => now()->subDay()->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'capacity' => 10,
            'status' => Item::STATUS_PUBLISHED,
        ])
        ->assertSessionHasErrors([
            'starts_at' => 'Дата початку має бути в майбутньому.',
        ]);

    $this->actingAs($admin)
        ->post(route('admin.items.store'), [
            'title' => 'Коротка назва події',
            'description' => 'Достатньо довгий опис події для проходження перевірки.',
            'category_id' => $category->id,
            'starts_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'capacity' => 10,
            'status' => Item::STATUS_PUBLISHED,
        ])
        ->assertSessionHasErrors([
            'ends_at' => 'Дата завершення має бути пізніше дати початку.',
        ]);
});

test('failed item creation redirects back with old input available to the form', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('admin.items.create'))
        ->post(route('admin.items.store'), ['title' => 'Ab'])
        ->assertRedirect(route('admin.items.create'));

    $this->actingAs($admin)
        ->get(route('admin.items.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/items/Create')
            ->where('old.title', 'Ab')
        );
});

test('admin can update an item and replace its image', function () {
    Storage::fake('public');
    Storage::disk('public')->put('items/old.jpg', 'old-image');

    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $startsAt = now()->addDays(7)->setTime(18, 0);

    $item = Item::factory()->create([
        'category_id' => $category->id,
        'starts_at' => $startsAt,
        'ends_at' => $startsAt->copy()->addHours(2),
        'capacity' => 10,
        'image_path' => 'items/old.jpg',
    ]);

    $this->actingAs($admin)
        ->put(route('admin.items.update', $item), [
            'title' => 'Оновлена назва воркшопу',
            'description' => 'Оновлений опис воркшопу, який містить достатньо символів.',
            'category_id' => $category->id,
            'starts_at' => $startsAt->format('Y-m-d\TH:i'),
            'ends_at' => $startsAt->copy()->addHours(3)->format('Y-m-d\TH:i'),
            'capacity' => 15,
            'status' => Item::STATUS_DRAFT,
            'image' => UploadedFile::fake()->image('new.png', 400, 400),
        ])
        ->assertRedirect(route('admin.items.index'));

    $item->refresh();

    expect($item->title)->toBe('Оновлена назва воркшопу');
    expect($item->capacity)->toBe(15);
    expect($item->status)->toBe(Item::STATUS_DRAFT);
    expect($item->image_path)->not->toBe('items/old.jpg');

    Storage::disk('public')->assertMissing('items/old.jpg');
    Storage::disk('public')->assertExists($item->image_path);
});

test('admin cannot reduce capacity below the number of active applications', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $startsAt = now()->addDays(7)->setTime(18, 0);

    $item = Item::factory()->create([
        'category_id' => $category->id,
        'starts_at' => $startsAt,
        'ends_at' => $startsAt->copy()->addHours(2),
        'capacity' => 10,
    ]);

    Application::factory()->count(3)->create(['item_id' => $item->id]);

    $this->actingAs($admin)
        ->put(route('admin.items.update', $item), [
            'title' => $item->title,
            'description' => $item->description,
            'category_id' => $category->id,
            'starts_at' => $startsAt->format('Y-m-d\TH:i'),
            'ends_at' => $startsAt->copy()->addHours(2)->format('Y-m-d\TH:i'),
            'capacity' => 2,
            'status' => $item->status,
        ])
        ->assertSessionHasErrors([
            'capacity' => 'Кількість місць не може бути меншою за кількість активних заявок (3).',
        ]);

    expect($item->fresh()->capacity)->toBe(10);
});

test('admin can delete an item without applications and its image', function () {
    Storage::fake('public');
    Storage::disk('public')->put('items/cover.jpg', 'image');

    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create(['image_path' => 'items/cover.jpg']);

    $this->actingAs($admin)
        ->delete(route('admin.items.destroy', $item))
        ->assertRedirect();

    $this->assertModelMissing($item);
    Storage::disk('public')->assertMissing('items/cover.jpg');
});

test('deleting an item with applications archives it instead of removing it', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create();
    $application = Application::factory()->create(['item_id' => $item->id]);

    $this->actingAs($admin)
        ->delete(route('admin.items.destroy', $item))
        ->assertRedirect();

    $this->assertModelExists($item);
    expect($item->fresh()->status)->toBe(Item::STATUS_ARCHIVED);
    $this->assertModelExists($application);
});

test('admin can view applications submitted for an item', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create();
    $applicant = User::factory()->create(['name' => 'Ірина Тестова']);
    $application = Application::factory()->create([
        'item_id' => $item->id,
        'user_id' => $applicant->id,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.items.applications', $item))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/items/Applications')
            ->where('item.id', $item->id)
            ->has('applications', 1)
            ->where('applications.0.id', $application->id)
            ->where('applications.0.user_name', 'Ірина Тестова')
            ->where('applications.0.user_email', $applicant->email)
            ->where('applications.0.status_label', 'Активна')
        );
});

test('admin statistics show summary cards and top five items by active applications', function () {
    $admin = User::factory()->admin()->create();

    $mostPopular = Item::factory()->create([
        'title' => 'Найпопулярніша подія',
        'status' => Item::STATUS_PUBLISHED,
    ]);
    Application::factory()->count(3)->create(['item_id' => $mostPopular->id]);
    Application::factory()->cancelled()->create(['item_id' => $mostPopular->id]);

    $second = Item::factory()->create([
        'title' => 'Друга подія',
        'status' => Item::STATUS_DRAFT,
    ]);
    Application::factory()->count(2)->create(['item_id' => $second->id]);

    $third = Item::factory()->create(['title' => 'Третя подія']);
    Application::factory()->create(['item_id' => $third->id]);

    Item::factory()->count(3)->create();

    $this->actingAs($admin)
        ->get(route('admin.statistics'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Statistics')
            ->where('stats.total_items', 6)
            ->where('stats.published_items', 5)
            ->where('stats.users', User::query()->count())
            ->where('stats.active_applications', 6)
            ->has('topItems', 5)
            ->where('topItems.0.id', $mostPopular->id)
            ->where('topItems.0.active_applications_count', 3)
            ->where('topItems.1.id', $second->id)
            ->where('topItems.1.active_applications_count', 2)
            ->where('topItems.2.id', $third->id)
        );
});
