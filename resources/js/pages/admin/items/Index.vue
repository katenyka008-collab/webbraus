<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    CalendarDays,
    CalendarPlus,
    ClipboardList,
    Globe,
    Pencil,
    Trash2,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AdminTabs from '@/components/admin/AdminTabs.vue';
import { formatDateTime } from '@/lib/datetime';
import type { Paginator } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Адмін панель', href: '/admin' },
            { title: 'Об’єкти каталогу', href: '/admin/items' },
        ],
    },
});

type AdminItemRow = {
    id: number;
    title: string;
    status: string;
    status_label: string;
    starts_at: string;
    capacity: number;
    image_url: string | null;
    category: {
        id: number;
        name: string;
    };
    applications_count: number;
    active_applications_count: number;
};

const props = defineProps<{
    items: Paginator<AdminItemRow>;
}>();

const pageLinks = computed(() =>
    props.items.links.filter(
        (link) => link.url !== null && /^\d+$/.test(link.label.trim()),
    ),
);

const statusClasses = (status: string): string => {
    switch (status) {
        case 'published':
            return 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400';
        case 'draft':
            return 'bg-amber-500/10 text-amber-600 dark:text-amber-400';
        case 'archived':
            return 'bg-slate-500/10 text-slate-600 dark:text-slate-400';
        default:
            return 'bg-muted text-muted-foreground';
    }
};

const destroyItem = (item: AdminItemRow): void => {
    const message =
        item.applications_count > 0
            ? `Видалити об’єкт «${item.title}»? Оскільки він має заявки, його буде переведено в архів.`
            : `Видалити об’єкт «${item.title}»? Цю дію не можна скасувати.`;

    if (window.confirm(message)) {
        router.delete(`/admin/items/${item.id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Об’єкти каталогу — адмін панель" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <AdminTabs />

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-400"
                >
                    <Globe class="h-3.5 w-3.5" />
                    Каталог
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    Об’єкти каталогу
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Створюйте, редагуйте та архівуйте події й воркшопи, а також
                    переглядайте подані заявки.
                </p>
            </div>

            <Link
                href="/admin/items/create"
                class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-indigo-500"
            >
                <CalendarPlus class="h-4 w-4" />
                Додати об’єкт
            </Link>
        </div>

        <section
            class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
        >
            <div
                class="flex flex-wrap items-center justify-between gap-2 border-b border-border px-5 py-4"
            >
                <div>
                    <h2 class="font-semibold">Усі об’єкти</h2>
                    <p class="text-xs text-muted-foreground">
                        Усього: {{ items.total }}
                    </p>
                </div>
                <Link
                    href="/items"
                    class="text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                >
                    Відкрити публічний каталог
                </Link>
            </div>

            <!-- Desktop table -->
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="border-b border-border text-left text-xs tracking-wide text-muted-foreground uppercase"
                        >
                            <th class="px-5 py-3 font-medium">Об’єкт</th>
                            <th class="px-5 py-3 font-medium">Дата початку</th>
                            <th class="px-5 py-3 font-medium">Місця</th>
                            <th class="px-5 py-3 font-medium">Заявки</th>
                            <th class="px-5 py-3 font-medium">Статус</th>
                            <th class="px-5 py-3 text-right font-medium">
                                Дії
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="item in items.data"
                            :key="item.id"
                            class="border-b border-border last:border-0 hover:bg-muted/40"
                        >
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-muted"
                                    >
                                        <img
                                            v-if="item.image_url"
                                            :src="item.image_url"
                                            :alt="item.title"
                                            class="h-full w-full object-cover"
                                        />
                                        <Globe
                                            v-else
                                            class="h-5 w-5 text-indigo-500/60"
                                        />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-medium">
                                            {{ item.title }}
                                        </p>
                                        <p
                                            class="mt-0.5 text-xs text-muted-foreground"
                                        >
                                            {{ item.category.name }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-muted-foreground">
                                {{ formatDateTime(item.starts_at) }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs font-medium"
                                >
                                    <Users class="h-3.5 w-3.5 text-muted-foreground" />
                                    {{ item.capacity }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-muted px-2.5 py-1 text-xs font-medium"
                                >
                                    <ClipboardList class="h-3.5 w-3.5" />
                                    {{ item.active_applications_count }} актив.
                                    / {{ item.applications_count }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="statusClasses(item.status)"
                                >
                                    {{ item.status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <Link
                                        :href="`/admin/items/${item.id}/applications`"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-border px-2.5 py-1.5 text-xs font-medium transition-colors hover:border-indigo-500/40 hover:bg-indigo-500/10 hover:text-indigo-600"
                                        title="Переглянути заявки"
                                    >
                                        <ClipboardList class="h-3.5 w-3.5" />
                                        Заявки
                                    </Link>
                                    <Link
                                        :href="`/admin/items/${item.id}/edit`"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border text-muted-foreground transition-colors hover:border-indigo-500/40 hover:bg-indigo-500/10 hover:text-indigo-600"
                                        title="Редагувати"
                                    >
                                        <Pencil class="h-3.5 w-3.5" />
                                    </Link>
                                    <button
                                        type="button"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border text-muted-foreground transition-colors hover:border-red-500/40 hover:bg-red-500/10 hover:text-red-600"
                                        title="Видалити"
                                        @click="destroyItem(item)"
                                    >
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Mobile cards -->
            <ul class="divide-y divide-border lg:hidden">
                <li
                    v-for="item in items.data"
                    :key="item.id"
                    class="space-y-3 p-4"
                >
                    <div class="flex items-start gap-3">
                        <span
                            class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-muted"
                        >
                            <img
                                v-if="item.image_url"
                                :src="item.image_url"
                                :alt="item.title"
                                class="h-full w-full object-cover"
                            />
                            <Globe v-else class="h-5 w-5 text-indigo-500/60" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium">{{ item.title }}</p>
                            <p class="text-xs text-muted-foreground">
                                {{ item.category.name }}
                            </p>
                        </div>
                        <span
                            class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium"
                            :class="statusClasses(item.status)"
                        >
                            {{ item.status_label }}
                        </span>
                    </div>

                    <div
                        class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted-foreground"
                    >
                        <span class="inline-flex items-center gap-1.5">
                            <CalendarDays class="h-3.5 w-3.5" />
                            {{ formatDateTime(item.starts_at) }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <Users class="h-3.5 w-3.5" />
                            Місць: {{ item.capacity }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <ClipboardList class="h-3.5 w-3.5" />
                            Заявок: {{ item.active_applications_count }} актив. /
                            {{ item.applications_count }}
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Link
                            :href="`/admin/items/${item.id}/applications`"
                            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-border px-3 py-2 text-xs font-medium transition-colors hover:bg-muted"
                        >
                            <ClipboardList class="h-3.5 w-3.5" />
                            Заявки
                        </Link>
                        <Link
                            :href="`/admin/items/${item.id}/edit`"
                            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-border px-3 py-2 text-xs font-medium transition-colors hover:bg-muted"
                        >
                            <Pencil class="h-3.5 w-3.5" />
                            Редагувати
                        </Link>
                        <button
                            type="button"
                            class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-2 text-xs text-muted-foreground transition-colors hover:border-red-500/40 hover:text-red-600"
                            @click="destroyItem(item)"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </li>
            </ul>

            <div
                v-if="items.data.length === 0"
                class="flex flex-col items-center gap-2 px-6 py-14 text-center"
            >
                <Globe class="h-8 w-8 text-muted-foreground" />
                <p class="font-medium">Об’єктів ще немає</p>
                <p class="text-sm text-muted-foreground">
                    Створіть перший об’єкт каталогу, щоб він з’явився тут.
                </p>
                <Link
                    href="/admin/items/create"
                    class="mt-2 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-500"
                >
                    <CalendarPlus class="h-4 w-4" />
                    Додати об’єкт
                </Link>
            </div>

            <!-- Pagination -->
            <div
                v-if="items.last_page > 1"
                class="flex flex-wrap items-center justify-center gap-1.5 border-t border-border p-4"
            >
                <Link
                    v-if="items.prev_page_url"
                    :href="items.prev_page_url"
                    preserve-scroll
                    class="rounded-lg border border-border px-3 py-1.5 text-sm font-medium transition-colors hover:bg-muted"
                >
                    Назад
                </Link>
                <span
                    v-else
                    class="cursor-not-allowed rounded-lg border border-border px-3 py-1.5 text-sm text-muted-foreground/60"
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
                                : 'border-border hover:bg-muted'
                        "
                    >
                        {{ link.label }}
                    </Link>
                </template>

                <Link
                    v-if="items.next_page_url"
                    :href="items.next_page_url"
                    preserve-scroll
                    class="rounded-lg border border-border px-3 py-1.5 text-sm font-medium transition-colors hover:bg-muted"
                >
                    Далі
                </Link>
                <span
                    v-else
                    class="cursor-not-allowed rounded-lg border border-border px-3 py-1.5 text-sm text-muted-foreground/60"
                >
                    Далі
                </span>
            </div>
        </section>
    </div>
</template>
