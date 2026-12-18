<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Адміністратор',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ],
        );

        $user = User::query()->updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Олена Коваленко',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
                'email_verified_at' => now(),
            ],
        );

        $testUser = User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
                'email_verified_at' => now(),
            ],
        );

        $unverifiedUser = User::query()->updateOrCreate(
            ['email' => 'testuser2026@example.com'],
            [
                'name' => 'Test User 2026',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_USER,
                'email_verified_at' => null,
            ],
        );

        $categories = collect([
            'Браузери та сумісність',
            'Безпека та приватність',
            'Веброзробка',
            'Продуктивність',
            'Тестування',
        ])->mapWithKeys(fn (string $name): array => [
            $name => Category::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            ),
        ]);

        $items = [
            [
                'category' => 'Браузери та сумісність',
                'title' => 'Тестування сайтів у Chrome DevTools',
                'description' => 'Практичний воркшоп із вбудованих інструментів розробника: інспектування DOM і CSS, налагодження JavaScript, аналіз мережевих запитів, вимірювання продуктивності та перевірка адаптивності на різних розмірах екрана.',
                'days' => 3,
                'capacity' => 20,
            ],
            [
                'category' => 'Безпека та приватність',
                'title' => 'Безпека браузера: приватність і трекери',
                'description' => 'Розбираємо, як браузери захищають користувачів: ізоляція сайтів, блокування сторонніх cookie, приватний режим, захист від фішингу та налаштування дозволів для камери й мікрофона.',
                'days' => 5,
                'capacity' => 15,
            ],
            [
                'category' => 'Веброзробка',
                'title' => 'Кросбраузерна верстка: Can I use на практиці',
                'description' => 'Вчимося писати CSS і JavaScript, які однаково працюють у Chrome, Firefox, Safari та Edge. Оглянемо Can I use, сучасні можливості платформи, прогресивне покращення та типові розбіжності рушіїв Blink, WebKit і Gecko.',
                'days' => 7,
                'capacity' => 25,
            ],
            [
                'category' => 'Продуктивність',
                'title' => 'Продуктивність вебсторінок у Safari та Chrome',
                'description' => 'Порівнюємо підходи до оптимізації завантаження й рендерингу в різних браузерах: Core Web Vitals, lazy loading, кешування ресурсів, апаратне прискорення та профілювання довгих задач у DevTools.',
                'days' => 10,
                'capacity' => 30,
            ],
            [
                'category' => 'Веброзробка',
                'title' => 'Розширення для Firefox: від ідеї до публікації',
                'description' => 'Створюємо власне розширення для Mozilla Firefox: маніфест, фоновий скрипт, робота з вкладками й закладками, а також публікація в каталозі addons.mozilla.org і правила перевірки безпеки.',
                'days' => 14,
                'capacity' => 12,
            ],
            [
                'category' => 'Тестування',
                'title' => 'Аудит доступності в Edge та Brave',
                'description' => 'Дізнаємося, як перевіряти доступність інтерфейсів у сучасних браузерах: навігація з клавіатури, семантика, контрастність, екранні читачі та вбудовані інструменти аудиту Lighthouse.',
                'days' => 18,
                'capacity' => 16,
            ],
            [
                'category' => 'Безпека та приватність',
                'title' => 'Менеджери паролів і двофакторна автентифікація',
                'description' => 'Оглядаємо вбудовані та сторонні менеджери паролів, генерацію надійних паролів, синхронізацію між пристроями та налаштування двофакторної автентифікації й парольних ключів.',
                'days' => 21,
                'capacity' => 18,
            ],
            [
                'category' => 'Браузери та сумісність',
                'title' => 'WebKit і сумісність із пристроями Apple',
                'description' => 'Особливості рушія WebKit, який використовується в Safari на macOS та iOS. Розберемо відмінності мобільної верстки, жести, viewport і типові проблеми, з якими стикаються розробники.',
                'days' => 25,
                'capacity' => 22,
            ],
            [
                'category' => 'Продуктивність',
                'title' => 'Майстерня: оптимізація зображень для вебу',
                'description' => 'Практична сесія про сучасні формати зображень — WebP та AVIF, адаптивні зображення через srcset, ліниве завантаження та вплив медіа на швидкість рендерингу сторінки в різних браузерах.',
                'days' => 29,
                'capacity' => 14,
                'status' => Item::STATUS_DRAFT,
            ],
            [
                'category' => 'Тестування',
                'title' => 'Сесія тестування браузерів: минула подія',
                'description' => 'Архівна подія, під час якої учасники порівнювали поведінку однакового сайту в Chrome, Firefox, Safari та Edge, збирали звіти про розбіжності рендерингу й обговорювали стратегії ручного тестування.',
                'days' => -10,
                'capacity' => 10,
                'status' => Item::STATUS_ARCHIVED,
            ],
            [
                'category' => 'Продуктивність',
                'title' => 'Мініконференція: швидкість завантаження сайту',
                'description' => 'Минула мініконференція про швидкість завантаження: як читати звіти Lighthouse, працювати з кешем браузера, оптимізувати критичний шлях рендерингу та вимірювати реальні показники користувачів.',
                'days' => -4,
                'capacity' => 40,
                'status' => Item::STATUS_PUBLISHED,
            ],
            [
                'category' => 'Безпека та приватність',
                'title' => 'Швидкий старт у Brave: блокування реклами та трекерів',
                'description' => 'Знайомимося з Brave як приватним браузером: вбудований блокувальник реклами, захист від відстеження, налаштування щитів, приватні вікна та вплив блокування на швидкість завантаження сайтів.',
                'days' => 32,
                'capacity' => 20,
            ],
            [
                'category' => 'Браузери та сумісність',
                'title' => 'Chrome для командної роботи: профілі та синхронізація',
                'description' => 'Налаштовуємо Chrome для командної роботи: окремі профілі, синхронізація закладок і паролів, керування розширеннями, гостьовий режим та організація робочих просторів без конфліктів між проєктами.',
                'days' => 36,
                'capacity' => 18,
            ],
            [
                'category' => 'Тестування',
                'title' => 'Практикум: повний аудит сайту в Lighthouse',
                'description' => 'Інтенсивний практикум із Lighthouse: запуск аудиту продуктивності, доступності, SEO та найкращих практик, читання звітів, пріоритезація знахідок і підготовка плану виправлень для реального сайту.',
                'days' => 40,
                'capacity' => 3,
            ],
            [
                'category' => 'Веброзробка',
                'title' => 'PWA у Safari: що працює, а що ні',
                'description' => 'Чернетка майбутнього воркшопу про прогресивні вебзастосунки в Safari: service workers, офлайн-режим, встановлення на екран домашнього екрана та обмеження WebKit на пристроях Apple.',
                'days' => 45,
                'capacity' => 20,
                'status' => Item::STATUS_DRAFT,
            ],
            [
                'category' => 'Браузери та сумісність',
                'title' => 'Минулий семінар: історія розвитку браузерів',
                'description' => 'Архівний семінар про еволюцію браузерів: від Mosaic і Netscape до сучасних Chrome, Firefox, Safari та Edge, війни браузерів, поява рушіїв і вплив стандартів на розвиток вебу.',
                'days' => -20,
                'capacity' => 25,
                'status' => Item::STATUS_ARCHIVED,
            ],
        ];

        $createdItems = [];

        foreach ($items as $data) {
            $startsAt = now()->addDays($data['days'])->setTime(18, 0);

            $item = Item::query()->updateOrCreate(
                ['title' => $data['title']],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'created_by' => $admin->id,
                    'description' => $data['description'],
                    'starts_at' => $startsAt,
                    'ends_at' => $startsAt->copy()->addHours(2),
                    'capacity' => $data['capacity'],
                    'status' => $data['status'] ?? Item::STATUS_PUBLISHED,
                ],
            );

            $createdItems[$data['title']] = $item;
        }

        $applications = [
            [$user, 'Тестування сайтів у Chrome DevTools', Application::STATUS_ACTIVE],
            [$testUser, 'Тестування сайтів у Chrome DevTools', Application::STATUS_ACTIVE],
            [$user, 'Безпека браузера: приватність і трекери', Application::STATUS_CANCELLED],
            [$user, 'Кросбраузерна верстка: Can I use на практиці', Application::STATUS_ACTIVE],
            [$testUser, 'Продуктивність вебсторінок у Safari та Chrome', Application::STATUS_ACTIVE],
            [$user, 'Розширення для Firefox: від ідеї до публікації', Application::STATUS_ACTIVE],
            [$user, 'Практикум: повний аудит сайту в Lighthouse', Application::STATUS_ACTIVE],
            [$testUser, 'Практикум: повний аудит сайту в Lighthouse', Application::STATUS_ACTIVE],
            [$unverifiedUser, 'Практикум: повний аудит сайту в Lighthouse', Application::STATUS_ACTIVE],
            [$user, 'Швидкий старт у Brave: блокування реклами та трекерів', Application::STATUS_ACTIVE],
            [$testUser, 'Швидкий старт у Brave: блокування реклами та трекерів', Application::STATUS_ACTIVE],
            [$admin, 'Швидкий старт у Brave: блокування реклами та трекерів', Application::STATUS_ACTIVE],
            [$user, 'Chrome для командної роботи: профілі та синхронізація', Application::STATUS_ACTIVE],
            [$admin, 'Chrome для командної роботи: профілі та синхронізація', Application::STATUS_ACTIVE],
            [$unverifiedUser, 'Chrome для командної роботи: профілі та синхронізація', Application::STATUS_ACTIVE],
            [$testUser, 'Менеджери паролів і двофакторна автентифікація', Application::STATUS_CANCELLED],
        ];

        foreach ($applications as [$applicant, $itemTitle, $status]) {
            Application::query()->updateOrCreate(
                [
                    'user_id' => $applicant->id,
                    'item_id' => $createdItems[$itemTitle]->id,
                ],
                ['status' => $status],
            );
        }
    }
}
