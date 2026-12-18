<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowRight,
    CalendarDays,
    FilterX,
    Globe,
    Search,
    Users,
} from '@lucide/vue';
import { computed, reactive } from 'vue';
import { formatDateTime } from '@/lib/datetime';
import type { Category, ItemSummary, Paginator } from '@/types';

const props = defineProps<{
    items: Paginator<ItemSummary>;
    categories: Category[];
    filters: {
        search: string;
        category_id: number | null;
        date_from: string | null;
        date_to: string | null;
    };
}>();

const filterForm = reactive({
    search: props.filters.search ?? '',
    category_id: props.filters.category_id
        ? String(props.filters.category_id)
        : '',
    date_from: props.filters.date_from ?? '',
    date_to: props.filters.date_to ?? '',
});

const hasActiveFilters = computed(
    () =>
        filterForm.search.trim() !== '' ||
        filterForm.category_id !== '' ||
        filterForm.date_from !== '' ||
        filterForm.date_to !== '',
);

const pageLinks = computed(() =>
    props.items.links.filter(
        (link) => link.url !== null && /^\d+$/.test(link.label.trim()),
    ),
);

const submitFilters = (): void => {
    const query: Record<string, string> = {};

    if (filterForm.search.trim() !== '') {
        query.search = filterForm.search.trim();
    }

    if (filterForm.category_id !== '') {
        query.category_id = filterForm.category_id;
    }

    if (filterForm.date_from !== '') {
        query.date_from = filterForm.date_from;
    }

    if (filterForm.date_to !== '') {
        query.date_to = filterForm.date_to;
    }

    router.get('/items', query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const resetFilters = (): void => {
    filterForm.search = '';
    filterForm.category_id = '';
    filterForm.date_from = '';
    filterForm.date_to = '';

    router.get(
        '/items',
        {},
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};
</script>

<template>
    <Head title="Каталог подій та воркшопів" />

    <div
        class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6 lg:px-8"
    >
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-400"
                >
                    <Globe class="h-3.5 w-3.5" />
                    Каталог
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    Події та воркшопи
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Опубліковані заходи про браузери, веброзробку, безпеку та
                    продуктивність. Знайдіть подію й подайте заявку.
                </p>
            </div>
        </div>

        <!-- Filters -->
        <section
            class="rounded-2xl border border-border bg-card p-5 shadow-sm"
        >
            <form
                class="grid gap-4 lg:grid-cols-[1.4fr_1fr_0.8fr_0.8fr_auto] lg:items-end"
                @submit.prevent="submitFilters"
            >
                <div class="grid gap-1.5">
                    <label
                        for="search"
                        class="text-xs font-medium text-muted-foreground"
                    >
                        Пошук
                    </label>
                    <div class="relative">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <input
                            id="search"
                            v-model="filterForm.search"
                            type="search"
                            placeholder="Назва або опис події"
                            class="h-10 w-full rounded-xl border border-border bg-background pr-3 pl-9 text-sm outline-none placeholder:text-muted-foreground focus:border-indigo-500/60"
                        />
                    </div>
                </div>

                <div class="grid gap-1.5">
                    <label
                        for="category_id"
                        class="text-xs font-medium text-muted-foreground"
                    >
                        Категорія
                    </label>
                    <select
                        id="category_id"
                        v-model="filterForm.category_id"
                        class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-indigo-500/60"
                    >
                        <option value="">Усі категорії</option>
                        <option
                            v-for="category in categories"
                            :key="category.id"
                            :value="String(category.id)"
                        >
                            {{ category.name }}
                        </option>
                    </select>
                </div>

                <div class="grid gap-1.5">
                    <label
                        for="date_from"
                        class="text-xs font-medium text-muted-foreground"
                    >
                        Дата від
                    </label>
                    <input
                        id="date_from"
                        v-model="filterForm.date_from"
                        type="date"
                        class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-indigo-500/60"
                    />
                </div>

                <div class="grid gap-1.5">
                    <label
                        for="date_to"
                        class="text-xs font-medium text-muted-foreground"
                    >
                        Дата до
                    </label>
                    <input
                        id="date_to"
                        v-model="filterForm.date_to"
                        type="date"
                        class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-indigo-500/60"
                    />
                </div>

                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="inline-flex h-10 flex-1 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 text-sm font-medium text-white transition-colors hover:bg-indigo-500 lg:flex-none"
                    >
                        <Search class="h-4 w-4" />
                        Застосувати
                    </button>
                    <button
                        type="button"
                        class="inline-flex h-10 items-center justify-center rounded-xl border border-border px-3 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                        title="Скинути фільтри"
                        :disabled="!hasActiveFilters"
                        :class="{ 'opacity-50': !hasActiveFilters }"
                        @click="resetFilters"
                    >
                        <FilterX class="h-4 w-4" />
                        <span class="sr-only">Скинути фільтри</span>
                    </button>
                </div>
            </form>
        </section>

        <!-- Results info -->
        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <p class="text-muted-foreground">
                <template v-if="items.total > 0">
                    Показано {{ items.from }}–{{ items.to }} із
                    {{ items.total }} подій
                </template>
                <template v-else>Нічого не знайдено</template>
            </p>
            <button
                v-if="hasActiveFilters"
                type="button"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                @click="resetFilters"
            >
                Скинути всі фільтри
            </button>
        </div>

        <!-- Catalog grid -->
        <div
            v-if="items.data.length > 0"
            class="grid gap-5 md:grid-cols-2 lg:grid-cols-3"
        >
            <article
                v-for="item in items.data"
                :key="item.id"
                class="group flex flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-sm transition-all hover:-translate-y-0.5 hover:border-indigo-500/40 hover:shadow-md"
            >
                <div class="relative h-44 overflow-hidden bg-muted">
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
                        <Globe class="h-12 w-12 text-indigo-500/50" />
                    </div>
                    <span
                        class="absolute top-3 left-3 rounded-full bg-background/90 px-2.5 py-1 text-xs font-medium text-indigo-600 shadow-sm backdrop-blur dark:text-indigo-400"
                    >
                        {{ item.category.name }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col p-5">
                    <h2
                        class="line-clamp-2 text-base font-semibold tracking-tight"
                    >
                        {{ item.title }}
                    </h2>
                    <p
                        class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-muted-foreground"
                    >
                        {{ item.description }}
                    </p>

                    <dl class="mt-4 grid gap-2 text-xs">
                        <div class="flex items-center gap-2 text-muted-foreground">
                            <CalendarDays class="h-4 w-4 text-indigo-500" />
                            <dt class="sr-only">Дата початку</dt>
                            <dd>{{ formatDateTime(item.starts_at) }}</dd>
                        </div>
                        <div class="flex items-center gap-2 text-muted-foreground">
                            <Users class="h-4 w-4 text-emerald-500" />
                            <dt class="sr-only">Вільні місця</dt>
                            <dd>
                                Вільно місць:
                                <span
                                    class="font-semibold"
                                    :class="
                                        item.available_spots > 0
                                            ? 'text-emerald-600 dark:text-emerald-400'
                                            : 'text-red-600 dark:text-red-400'
                                    "
                                >
                                    {{ item.available_spots }}
                                </span>
                                із {{ item.capacity }}
                            </dd>
                        </div>
                    </dl>

                    <Link
                        :href="`/items/${item.id}`"
                        class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl border border-border px-4 py-2.5 text-sm font-medium transition-colors group-hover:border-indigo-500/40 group-hover:bg-indigo-500 group-hover:text-white"
                    >
                        Детальніше
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </article>
        </div>

        <!-- Empty state -->
        <div
            v-else
            class="flex flex-col items-center gap-2 rounded-2xl border border-dashed border-border bg-card px-6 py-16 text-center"
        >
            <span
                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-muted text-muted-foreground"
            >
                <Search class="h-5 w-5" />
            </span>
            <p class="font-medium">Подій не знайдено</p>
            <p class="max-w-sm text-sm text-muted-foreground">
                Спробуйте змінити пошуковий запит, категорію або діапазон дат.
                Також можна скинути всі фільтри.
            </p>
            <button
                v-if="hasActiveFilters"
                type="button"
                class="mt-2 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-500"
                @click="resetFilters"
            >
                <FilterX class="h-4 w-4" />
                Скинути фільтри
            </button>
        </div>

        <!-- Pagination -->
        <nav
            v-if="items.last_page > 1"
            class="flex flex-wrap items-center justify-center gap-1.5"
            aria-label="Пагінація каталогу"
        >
            <Link
                v-if="items.prev_page_url"
                :href="items.prev_page_url"
                preserve-scroll
                class="rounded-lg border border-border bg-card px-3 py-1.5 text-sm font-medium transition-colors hover:bg-muted"
            >
                Назад
            </Link>
            <span
                v-else
                class="cursor-not-allowed rounded-lg border border-border bg-card px-3 py-1.5 text-sm text-muted-foreground/60"
            >
                Назад
            </span>

            <template v-for="link in pageLinks" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    class="min-w-9 rounded-lg border px-3 py-1.5 text-center text-sm font-medium transition-colors"
                    :class="
                        link.active
                            ? 'border-indigo-500 bg-indigo-500 text-white'
                            : 'border-border bg-card hover:bg-muted'
                    "
                >
                    {{ link.label }}
                </Link>
            </template>

            <Link
                v-if="items.next_page_url"
                :href="items.next_page_url"
                preserve-scroll
                class="rounded-lg border border-border bg-card px-3 py-1.5 text-sm font-medium transition-colors hover:bg-muted"
            >
                Далі
            </Link>
            <span
                v-else
                class="cursor-not-allowed rounded-lg border border-border bg-card px-3 py-1.5 text-sm text-muted-foreground/60"
            >
                Далі
            </span>
        </nav>
    </div>
</template>
