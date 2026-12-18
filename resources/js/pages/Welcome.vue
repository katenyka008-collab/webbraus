<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    ArrowUpRight,
    Bookmark,
    BookOpen,
    CalendarDays,
    Code2,
    Compass,
    Download,
    ExternalLink,
    EyeOff,
    Globe,
    History,
    KeyRound,
    Layers,
    Menu,
    Moon,
    Puzzle,
    RefreshCw,
    Search,
    ShieldCheck,
    Sparkles,
    Sun,
    Users,
    X,
    Zap,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import { useAppearance } from '@/composables/useAppearance';
import { formatDateTime } from '@/lib/datetime';
import type { ItemSummary } from '@/types';

const props = defineProps<{
    upcomingItems: ItemSummary[];
}>();

const { resolvedAppearance, updateAppearance } = useAppearance();

const page = usePage();
const authUser = computed(
    () => page.props.auth?.user as { name: string; role: string } | null,
);

const isDark = computed(() => resolvedAppearance.value === 'dark');

const toggleTheme = () => {
    updateAppearance(isDark.value ? 'light' : 'dark');
};

const menuOpen = ref(false);

const navigation = [
    { label: 'Каталог', href: '/items' },
    { label: 'Призначення', href: '#purpose' },
    { label: 'Популярні браузери', href: '#browsers' },
    { label: 'Актуальні події', href: '#events' },
    { label: 'Основні функції', href: '#features' },
    { label: 'Корисні посилання', href: '#links' },
];

const featuredUpcomingItems = computed(() => props.upcomingItems.slice(0, 3));

const purposeCards = [
    {
        icon: Globe,
        title: 'Доступ до вебсайтів',
        text: 'Браузер надсилає запити до серверів і показує сторінки, зображення, відео та застосунки з усього світу.',
    },
    {
        icon: Layers,
        title: 'Обробка вебсторінок',
        text: 'HTML, CSS і JavaScript перетворюються на зрозумілий інтерфейс, з яким можна взаємодіяти.',
    },
    {
        icon: ShieldCheck,
        title: 'Безпека в мережі',
        text: 'Перевірка сертифікатів, захист від фішингу та пісочниця для вкладок і завантажених файлів.',
    },
    {
        icon: Bookmark,
        title: 'Збереження даних',
        text: 'Закладки, історія, паролі та сесії дають змогу повертатися до потрібного в один клік.',
    },
];

const browsers = [
    {
        name: 'Google Chrome',
        engine: 'Blink',
        share: 66,
        color: '#4285F4',
        letter: 'G',
        text: 'Найпоширеніший браузер світу. Швидкий, з великою кількістю розширень і синхронізацією через акаунт Google.',
        url: 'https://www.google.com/chrome/',
    },
    {
        name: 'Safari',
        engine: 'WebKit',
        share: 18,
        color: '#0FB5EE',
        letter: 'S',
        text: 'Стандартний браузер Apple. Оптимізований під macOS та iOS, ощадливо витрачає заряд і підтримує приватність.',
        url: 'https://www.apple.com/safari/',
    },
    {
        name: 'Microsoft Edge',
        engine: 'Blink',
        share: 5,
        color: '#0FA47F',
        letter: 'e',
        text: 'Сучасний браузер Microsoft на рушії Chromium. Має режим читання, вертикальні вкладки та вбудований Copilot.',
        url: 'https://www.microsoft.com/edge',
    },
    {
        name: 'Mozilla Firefox',
        engine: 'Gecko',
        share: 3,
        color: '#FF7139',
        letter: 'F',
        text: 'Незалежний браузер із власним рушієм Gecko. Відомий відкритим кодом і турботою про приватність.',
        url: 'https://www.mozilla.org/firefox/',
    },
    {
        name: 'Opera',
        engine: 'Blink',
        share: 2,
        color: '#FF1B2D',
        letter: 'O',
        text: 'Браузер із вбудованим VPN, блокувальником реклами та боковою панеллю месенджерів.',
        url: 'https://www.opera.com/',
    },
    {
        name: 'Brave',
        engine: 'Blink',
        share: 1,
        color: '#FB542B',
        letter: 'B',
        text: 'Орієнтований на приватність браузер, який за замовчуванням блокує трекери й настирливу рекламу.',
        url: 'https://brave.com/',
    },
];

const features = [
    {
        icon: Layers,
        title: 'Вкладки',
        text: 'Кілька сторінок одночасно в одному вікні — з групуванням і відновленням сесії.',
    },
    {
        icon: Search,
        title: 'Розумна адресна строка',
        text: 'Пошук, перехід за URL та підказки прямо з панелі адреси.',
    },
    {
        icon: Bookmark,
        title: 'Закладки',
        text: 'Збереження улюблених сторінок з теками, тегами та швидким доступом.',
    },
    {
        icon: History,
        title: 'Історія переглядів',
        text: 'Пошук раніше відвіданих сторінок і швидке повернення до них.',
    },
    {
        icon: Puzzle,
        title: 'Розширення',
        text: 'Додаткові можливості: блокувальники реклами, перекладачі, менеджери паролів.',
    },
    {
        icon: EyeOff,
        title: 'Приватний режим',
        text: 'Сесія без збереження історії, cookie та даних форм на пристрої.',
    },
    {
        icon: KeyRound,
        title: 'Менеджер паролів',
        text: 'Генерація, збереження й автозаповнення складних паролів.',
    },
    {
        icon: Download,
        title: 'Завантаження файлів',
        text: 'Керування завантаженнями, відновлення перерваних передач і перевірка безпеки.',
    },
    {
        icon: RefreshCw,
        title: 'Синхронізація',
        text: 'Єдині закладки, паролі та налаштування на всіх ваших пристроях.',
    },
    {
        icon: Code2,
        title: 'Інструменти розробника',
        text: 'DevTools для перегляду коду, мережі, продуктивності та помилок консолі.',
    },
    {
        icon: BookOpen,
        title: 'Режим читання',
        text: 'Очищення статті від реклами й зайвих елементів для комфортного читання.',
    },
    {
        icon: Zap,
        title: 'Апаратне прискорення',
        text: 'Використання GPU для плавного відео, анімацій і складних інтерфейсів.',
    },
];

const links = [
    {
        icon: BookOpen,
        name: 'MDN Web Docs',
        description:
            'Найповніша документація з HTML, CSS, JavaScript і вебплатформи від Mozilla.',
        url: 'https://developer.mozilla.org/',
    },
    {
        icon: Compass,
        name: 'Can I use',
        description:
            'Перевірка підтримки вебтехнологій у різних браузерах і версіях.',
        url: 'https://caniuse.com/',
    },
    {
        icon: Sparkles,
        name: 'web.dev',
        description:
            'Гайди Google про продуктивність, доступність і сучасні можливості вебу.',
        url: 'https://web.dev/',
    },
    {
        icon: Code2,
        name: 'Chrome DevTools',
        description:
            'Документація інструментів розробника в Google Chrome та Edge.',
        url: 'https://developer.chrome.com/docs/devtools/',
    },
    {
        icon: Globe,
        name: 'W3C',
        description:
            'Консорціум, що розробляє відкриті стандарти Всесвітньої павутини.',
        url: 'https://www.w3.org/',
    },
    {
        icon: ShieldCheck,
        name: 'Have I Been Pwned',
        description:
            'Перевірка, чи не потрапили ваші email або паролі у витоки даних.',
        url: 'https://haveibeenpwned.com/',
    },
    {
        icon: Layers,
        name: 'StatCounter',
        description:
            'Статистика частки ринку браузерів, операційних систем і пристроїв.',
        url: 'https://gs.statcounter.com/',
    },
    {
        icon: ExternalLink,
        name: 'BrowserStack',
        description:
            'Тестування сайтів у реальних браузерах на різних платформах.',
        url: 'https://www.browserstack.com/',
    },
];

const stats = [
    { value: '5+ млрд', label: 'користувачів інтернету' },
    { value: '3', label: 'основні рушії: Blink, WebKit, Gecko' },
    { value: '~90%', label: 'трафіку проходить через браузер' },
    { value: '1991', label: 'рік появи першого браузера' },
];
</script>

<template>
    <Head title="Веббраузери — путівник у світ інтернету">
        <meta
            name="description"
            content="Навчальний сайт про веббраузери: призначення, популярні програми, основні функції та корисні посилання."
        />
    </Head>

    <div class="min-h-screen bg-background text-foreground antialiased">
        <!-- Header -->
        <header
            class="sticky top-0 z-50 border-b border-border/70 bg-background/80 backdrop-blur-lg"
        >
            <div
                class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8"
            >
                <a href="#top" class="flex items-center gap-2.5">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-500 text-white shadow-lg shadow-indigo-500/25"
                    >
                        <Globe class="h-5 w-5" />
                    </span>
                    <span class="text-base font-semibold tracking-tight">
                        Веббраузери
                    </span>
                </a>

                <nav class="hidden items-center gap-0.5 lg:flex">
                    <template
                        v-for="item in navigation"
                        :key="item.href"
                    >
                        <Link
                            v-if="item.href.startsWith('/')"
                            :href="item.href"
                            class="rounded-lg px-2.5 py-2 text-sm font-medium whitespace-nowrap text-indigo-600 transition-colors hover:bg-muted hover:text-foreground dark:text-indigo-400"
                        >
                            {{ item.label }}
                        </Link>
                        <a
                            v-else
                            :href="item.href"
                            class="rounded-lg px-2.5 py-2 text-sm whitespace-nowrap text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                        >
                            {{ item.label }}
                        </a>
                    </template>
                </nav>

                <div class="flex items-center gap-2">
                    <div class="hidden items-center gap-1 lg:flex">
                        <template v-if="authUser">
                            <Link
                                href="/account"
                                class="rounded-lg px-3 py-2 text-sm font-medium whitespace-nowrap text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                            >
                                Кабінет
                            </Link>
                            <Link
                                v-if="authUser.role === 'admin'"
                                href="/admin"
                                class="rounded-lg border border-border px-3 py-1.5 text-sm font-medium whitespace-nowrap transition-colors hover:bg-muted"
                            >
                                Адмін панель
                            </Link>
                        </template>
                        <template v-else>
                            <Link
                                href="/login"
                                class="rounded-lg px-3 py-2 text-sm font-medium whitespace-nowrap text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                            >
                                Увійти
                            </Link>
                            <Link
                                href="/register"
                                class="rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-medium whitespace-nowrap text-white transition-colors hover:bg-indigo-500"
                            >
                                Реєстрація
                            </Link>
                        </template>
                    </div>

                    <button
                        type="button"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-border text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                        :aria-label="
                            isDark
                                ? 'Увімкнути світлу тему'
                                : 'Увімкнути темну тему'
                        "
                        @click="toggleTheme"
                    >
                        <Sun v-if="isDark" class="h-4.5 w-4.5" />
                        <Moon v-else class="h-4.5 w-4.5" />
                    </button>

                    <button
                        type="button"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-border text-muted-foreground transition-colors hover:bg-muted hover:text-foreground lg:hidden"
                        aria-label="Відкрити меню"
                        @click="menuOpen = !menuOpen"
                    >
                        <X v-if="menuOpen" class="h-4.5 w-4.5" />
                        <Menu v-else class="h-4.5 w-4.5" />
                    </button>
                </div>
            </div>

            <div
                v-if="menuOpen"
                class="border-t border-border bg-background px-4 py-3 lg:hidden"
            >
                <template v-for="item in navigation" :key="item.href">
                    <Link
                        v-if="item.href.startsWith('/')"
                        :href="item.href"
                        class="block rounded-lg px-3 py-2.5 text-sm font-medium text-indigo-600 hover:bg-muted dark:text-indigo-400"
                        @click="menuOpen = false"
                    >
                        {{ item.label }}
                    </Link>
                    <a
                        v-else
                        :href="item.href"
                        class="block rounded-lg px-3 py-2.5 text-sm text-muted-foreground hover:bg-muted hover:text-foreground"
                        @click="menuOpen = false"
                    >
                        {{ item.label }}
                    </a>
                </template>

                <div class="mt-2 border-t border-border pt-2">
                    <template v-if="authUser">
                        <Link
                            href="/account"
                            class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-muted"
                            @click="menuOpen = false"
                        >
                            Мій акаунт
                        </Link>
                        <Link
                            v-if="authUser.role === 'admin'"
                            href="/admin"
                            class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-muted"
                            @click="menuOpen = false"
                        >
                            Адмін панель
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            href="/login"
                            class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-muted"
                            @click="menuOpen = false"
                        >
                            Увійти
                        </Link>
                        <Link
                            href="/register"
                            class="mt-1 block rounded-lg bg-indigo-600 px-3 py-2.5 text-center text-sm font-medium text-white"
                            @click="menuOpen = false"
                        >
                            Реєстрація
                        </Link>
                    </template>
                </div>
            </div>
        </header>

        <main id="top">
            <!-- Hero -->
            <section class="relative overflow-hidden">
                <div
                    class="pointer-events-none absolute inset-0 bg-[radial-gradient(60%_50%_at_50%_0%,rgba(99,102,241,0.18),transparent_70%)]"
                />
                <div
                    class="mx-auto w-full max-w-6xl px-4 pt-16 pb-14 sm:px-6 sm:pt-24 lg:px-8"
                >
                    <div class="mx-auto max-w-3xl text-center">
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-border bg-card px-3.5 py-1.5 text-xs font-medium text-muted-foreground shadow-sm"
                        >
                            <Sparkles class="h-3.5 w-3.5 text-indigo-500" />
                            Навчальний путівник у світ інтернету
                        </span>

                        <h1
                            class="mt-6 text-4xl font-bold tracking-tight text-balance sm:text-5xl lg:text-6xl"
                        >
                            Веббраузер —
                            <span class="text-indigo-500 dark:text-indigo-400">
                                вікно у всесвітню мережу
                            </span>
                        </h1>

                        <p
                            class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-muted-foreground sm:text-lg"
                        >
                            Програма, яка перетворює код сайтів на зрозумілі
                            сторінки. Дізнайтеся, навіщо потрібен браузер, які
                            браузери найпопулярніші та які можливості вони
                            пропонують щодня.
                        </p>

                        <div
                            class="mt-8 flex flex-wrap items-center justify-center gap-3"
                        >
                            <Link
                                href="/items"
                                class="inline-flex items-center gap-2 rounded-xl bg-foreground px-5 py-2.5 text-sm font-medium text-background transition-transform hover:-translate-y-0.5"
                            >
                                Перейти до каталогу
                                <ArrowRight class="h-4 w-4" />
                            </Link>
                            <a
                                href="#browsers"
                                class="inline-flex items-center gap-2 rounded-xl border border-border bg-card px-5 py-2.5 text-sm font-medium transition-colors hover:bg-muted"
                            >
                                Популярні браузери
                            </a>
                        </div>
                    </div>

                    <dl
                        class="mx-auto mt-14 grid max-w-4xl grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4"
                    >
                        <div
                            v-for="stat in stats"
                            :key="stat.label"
                            class="rounded-2xl border border-border bg-card/70 p-4 text-center shadow-sm backdrop-blur sm:p-5"
                        >
                            <dt
                                class="text-xl font-semibold tracking-tight sm:text-2xl"
                            >
                                {{ stat.value }}
                            </dt>
                            <dd
                                class="mt-1 text-xs leading-snug text-muted-foreground"
                            >
                                {{ stat.label }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </section>

            <!-- Purpose -->
            <section id="purpose" class="scroll-mt-20 border-t border-border">
                <div
                    class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8"
                >
                    <div class="max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-widest text-indigo-500 uppercase"
                        >
                            01 · Призначення
                        </p>
                        <h2
                            class="mt-3 text-3xl font-bold tracking-tight text-balance sm:text-4xl"
                        >
                            Для чого потрібні браузери
                        </h2>
                        <p class="mt-4 leading-relaxed text-muted-foreground">
                            Браузер — це клієнтська програма для роботи з
                            вебом. Він звертається до серверів за допомогою
                            HTTP/HTTPS, отримує код сторінки та відтворює його
                            на екрані. Без браузера інтернет залишався б набором
                            технічних даних.
                        </p>
                    </div>

                    <div class="mt-10 grid gap-4 sm:grid-cols-2">
                        <article
                            v-for="card in purposeCards"
                            :key="card.title"
                            class="group rounded-2xl border border-border bg-card p-6 shadow-sm transition-all hover:-translate-y-0.5 hover:border-indigo-500/40 hover:shadow-md"
                        >
                            <span
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-500 transition-colors group-hover:bg-indigo-500 group-hover:text-white"
                            >
                                <component :is="card.icon" class="h-5 w-5" />
                            </span>
                            <h3 class="mt-4 font-semibold">{{ card.title }}</h3>
                            <p
                                class="mt-2 text-sm leading-relaxed text-muted-foreground"
                            >
                                {{ card.text }}
                            </p>
                        </article>
                    </div>

                    <div
                        class="mt-6 flex items-start gap-3 rounded-2xl border border-amber-500/30 bg-amber-500/5 p-5 text-sm leading-relaxed"
                    >
                        <Zap class="mt-0.5 h-4.5 w-4.5 shrink-0 text-amber-500" />
                        <p>
                            <strong class="font-semibold">Важливо:</strong>
                            браузер і пошукова система — це різні речі. Chrome,
                            Firefox чи Safari — програми для перегляду сайтів, а
                            Google, Bing чи DuckDuckGo — сервіси, які шукають
                            інформацію в цих сайтах.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Browsers -->
            <section
                id="browsers"
                class="scroll-mt-20 border-t border-border bg-muted/40"
            >
                <div
                    class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8"
                >
                    <div class="max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-widest text-indigo-500 uppercase"
                        >
                            02 · Популярність
                        </p>
                        <h2
                            class="mt-3 text-3xl font-bold tracking-tight text-balance sm:text-4xl"
                        >
                            Популярні браузери
                        </h2>
                        <p class="mt-4 leading-relaxed text-muted-foreground">
                            Частка ринку наведена орієнтовно за даними
                            StatCounter. Більшість сучасних браузерів працюють на
                            рушіях Chromium (Blink), WebKit або Gecko.
                        </p>
                    </div>

                    <div class="mt-10 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <article
                            v-for="(browser, index) in browsers"
                            :key="browser.name"
                            class="flex flex-col rounded-2xl border border-border bg-card p-6 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md"
                        >
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-11 w-11 items-center justify-center rounded-xl text-lg font-bold text-white shadow-sm"
                                        :style="{
                                            backgroundColor: browser.color,
                                        }"
                                        aria-hidden="true"
                                    >
                                        {{ browser.letter }}
                                    </span>
                                    <div>
                                        <h3 class="font-semibold">
                                            {{ browser.name }}
                                        </h3>
                                        <p class="text-xs text-muted-foreground">
                                            {{ browser.engine }} · рушій
                                        </p>
                                    </div>
                                </div>
                                <span
                                    class="rounded-full border border-border px-2 py-0.5 text-xs font-medium text-muted-foreground"
                                >
                                    #{{ index + 1 }}
                                </span>
                            </div>

                            <p
                                class="mt-4 flex-1 text-sm leading-relaxed text-muted-foreground"
                            >
                                {{ browser.text }}
                            </p>

                            <div class="mt-5">
                                <div
                                    class="flex items-center justify-between text-xs"
                                >
                                    <span class="text-muted-foreground"
                                        >Частка ринку</span
                                    >
                                    <span class="font-semibold"
                                        >~{{ browser.share }}%</span
                                    >
                                </div>
                                <div
                                    class="mt-2 h-1.5 overflow-hidden rounded-full bg-muted"
                                >
                                    <div
                                        class="h-full rounded-full"
                                        :style="{
                                            width: `${browser.share}%`,
                                            backgroundColor: browser.color,
                                        }"
                                    />
                                </div>
                            </div>

                            <a
                                :href="browser.url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-indigo-500 hover:underline"
                            >
                                Офіційний сайт
                                <ArrowUpRight class="h-3.5 w-3.5" />
                            </a>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Events -->
            <section id="events" class="scroll-mt-20 border-t border-border">
                <div
                    class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8"
                >
                    <div
                        class="flex flex-wrap items-end justify-between gap-6"
                    >
                        <div class="max-w-2xl">
                            <p
                                class="text-sm font-semibold tracking-widest text-indigo-500 uppercase"
                            >
                                03 · Каталог подій
                            </p>
                            <h2
                                class="mt-3 text-3xl font-bold tracking-tight text-balance sm:text-4xl"
                            >
                                Актуальні події та воркшопи
                            </h2>
                            <p
                                class="mt-4 leading-relaxed text-muted-foreground"
                            >
                                Найближчі опубліковані заходи з каталогу.
                                Обирайте подію, подавайте заявку та слідкуйте за
                                вільними місцями.
                            </p>
                        </div>

                        <Link
                            href="/items"
                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-indigo-500"
                        >
                            Перейти до каталогу
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                    </div>

                    <div
                        v-if="featuredUpcomingItems.length > 0"
                        class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3"
                    >
                        <Link
                            v-for="item in featuredUpcomingItems"
                            :key="item.id"
                            :href="`/items/${item.id}`"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-sm transition-all hover:-translate-y-0.5 hover:border-indigo-500/40 hover:shadow-md"
                        >
                            <div class="relative h-40 overflow-hidden bg-muted">
                                <img
                                    v-if="item.image_url"
                                    :src="item.image_url"
                                    :alt="item.title"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                />
                                <div
                                    v-else
                                    class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-500/15 via-sky-500/10 to-cyan-500/15"
                                >
                                    <Globe
                                        class="h-10 w-10 text-indigo-500/50"
                                    />
                                </div>
                                <span
                                    class="absolute top-3 left-3 rounded-full bg-background/90 px-2.5 py-1 text-xs font-medium text-indigo-600 shadow-sm backdrop-blur dark:text-indigo-400"
                                >
                                    {{ item.category.name }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <h3
                                    class="line-clamp-2 font-semibold tracking-tight"
                                >
                                    {{ item.title }}
                                </h3>
                                <p
                                    class="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-muted-foreground"
                                >
                                    {{ item.description }}
                                </p>

                                <div
                                    class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-muted-foreground"
                                >
                                    <span
                                        class="inline-flex items-center gap-1.5"
                                    >
                                        <CalendarDays
                                            class="h-3.5 w-3.5 text-indigo-500"
                                        />
                                        {{ formatDateTime(item.starts_at) }}
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1.5"
                                    >
                                        <Users
                                            class="h-3.5 w-3.5 text-emerald-500"
                                        />
                                        <span
                                            :class="
                                                item.available_spots > 0
                                                    ? 'text-emerald-600 dark:text-emerald-400'
                                                    : 'text-red-600 dark:text-red-400'
                                            "
                                        >
                                            Вільно {{ item.available_spots }}
                                        </span>
                                        із {{ item.capacity }}
                                    </span>
                                </div>

                                <span
                                    class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 group-hover:underline dark:text-indigo-400"
                                >
                                    Детальніше
                                    <ArrowRight class="h-4 w-4" />
                                </span>
                            </div>
                        </Link>
                    </div>

                    <div
                        v-else
                        class="mt-10 rounded-2xl border border-dashed border-border bg-card px-6 py-12 text-center"
                    >
                        <p class="font-medium">
                            Найближчих подій поки немає
                        </p>
                        <p class="mt-1 text-sm text-muted-foreground">
                            Зазирніть до каталогу, щоб переглянути всі доступні
                            заходи.
                        </p>
                        <Link
                            href="/items"
                            class="mt-4 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-500"
                        >
                            Перейти до каталогу
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Features -->
            <section id="features" class="scroll-mt-20 border-t border-border">
                <div
                    class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8"
                >
                    <div class="max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-widest text-indigo-500 uppercase"
                        >
                            04 · Можливості
                        </p>
                        <h2
                            class="mt-3 text-3xl font-bold tracking-tight text-balance sm:text-4xl"
                        >
                            Основні функції
                        </h2>
                        <p class="mt-4 leading-relaxed text-muted-foreground">
                            Сучасний браузер — це ціле середовище для роботи,
                            навчання й розваг. Ось можливості, якими ви
                            користуєтеся щодня, навіть не помічаючи цього.
                        </p>
                    </div>

                    <div
                        class="mt-10 grid gap-px overflow-hidden rounded-2xl border border-border bg-border sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <article
                            v-for="feature in features"
                            :key="feature.title"
                            class="group bg-card p-6 transition-colors hover:bg-muted/60"
                        >
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 transition-colors group-hover:bg-cyan-500 group-hover:text-white dark:text-cyan-400"
                                >
                                    <component
                                        :is="feature.icon"
                                        class="h-4.5 w-4.5"
                                    />
                                </span>
                                <h3 class="font-semibold">
                                    {{ feature.title }}
                                </h3>
                            </div>
                            <p
                                class="mt-3 text-sm leading-relaxed text-muted-foreground"
                            >
                                {{ feature.text }}
                            </p>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Links -->
            <section
                id="links"
                class="scroll-mt-20 border-t border-border bg-muted/40"
            >
                <div
                    class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8"
                >
                    <div class="max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-widest text-indigo-500 uppercase"
                        >
                            05 · Додаткові матеріали
                        </p>
                        <h2
                            class="mt-3 text-3xl font-bold tracking-tight text-balance sm:text-4xl"
                        >
                            Корисні посилання
                        </h2>
                        <p class="mt-4 leading-relaxed text-muted-foreground">
                            Ресурси для тих, хто хоче глибше розібратися у
                            вебтехнологіях, перевірити сумісність браузерів або
                            подбати про безпеку.
                        </p>
                    </div>

                    <div class="mt-10 grid gap-4 sm:grid-cols-2">
                        <a
                            v-for="link in links"
                            :key="link.name"
                            :href="link.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex items-start gap-4 rounded-2xl border border-border bg-card p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:border-indigo-500/40 hover:shadow-md"
                        >
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-500 transition-colors group-hover:bg-indigo-500 group-hover:text-white"
                            >
                                <component :is="link.icon" class="h-5 w-5" />
                            </span>
                            <span class="min-w-0">
                                <span
                                    class="flex items-center gap-1.5 font-medium"
                                >
                                    {{ link.name }}
                                    <ArrowUpRight
                                        class="h-3.5 w-3.5 text-muted-foreground transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                                    />
                                </span>
                                <span
                                    class="mt-1 block text-sm leading-relaxed text-muted-foreground"
                                >
                                    {{ link.description }}
                                </span>
                            </span>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-border">            <div
                class="mx-auto flex w-full max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-muted-foreground sm:flex-row sm:px-6 lg:px-8"
            >
                <div class="flex items-center gap-2.5">
                    <span
                        class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-cyan-500 text-white"
                    >
                        <Globe class="h-4 w-4" />
                    </span>
                    <span>Веббраузери · навчальний проєкт</span>
                </div>
                <p>© {{ new Date().getFullYear() }} · Laravel + Inertia + Vue</p>
            </div>
        </footer>
    </div>
</template>
