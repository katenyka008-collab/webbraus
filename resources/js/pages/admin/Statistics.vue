<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    BarChart3,
    CalendarDays,
    ClipboardList,
    Globe,
    Trophy,
    UserRound,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AdminTabs from '@/components/admin/AdminTabs.vue';
import { formatDateTime } from '@/lib/datetime';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Адмін панель', href: '/admin' },
            { title: 'Статистика', href: '/admin/statistics' },
        ],
    },
});

type TopItem = {
    id: number;
    title: string;
    status: string;
    status_label: string;
    starts_at: string;
    capacity: number;
    active_applications_count: number;
    available_spots: number;
    category: {
        id: number;
        name: string;
    };
};

const props = defineProps<{
    stats: {
        total_items: number;
        published_items: number;
        users: number;
        active_applications: number;
    };
    topItems: TopItem[];
}>();

const statCards = computed(() => [
    {
        label: 'Усього об’єктів',
        value: props.stats.total_items,
        icon: Globe,
        color: 'text-indigo-500 bg-indigo-500/10',
    },
    {
        label: 'Опубліковано',
        value: props.stats.published_items,
        icon: CalendarDays,
        color: 'text-emerald-500 bg-emerald-500/10',
    },
    {
        label: 'Користувачів',
        value: props.stats.users,
        icon: Users,
        color: 'text-sky-500 bg-sky-500/10',
    },
    {
        label: 'Активних заявок',
        value: props.stats.active_applications,
        icon: ClipboardList,
        color: 'text-violet-500 bg-violet-500/10',
    },
]);
</script>

<template>
    <Head title="Статистика — адмін панель" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <AdminTabs />

        <div>
            <div
                class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-400"
            >
                <BarChart3 class="h-3.5 w-3.5" />
                Аналітика
            </div>
            <h1 class="mt-3 text-2xl font-bold tracking-tight">Статистика</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Ключові показники каталогу та найпопулярніші об’єкти за
                кількістю активних заявок.
            </p>
        </div>

        <!-- Stats -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div
                v-for="card in statCards"
                :key="card.label"
                class="rounded-2xl border border-border bg-card p-5 shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <p class="text-sm text-muted-foreground">{{ card.label }}</p>
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl"
                        :class="card.color"
                    >
                        <component :is="card.icon" class="h-4.5 w-4.5" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-bold tracking-tight">
                    {{ card.value }}
                </p>
            </div>
        </div>

        <!-- Top 5 -->
        <section
            class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
        >
            <div
                class="flex flex-wrap items-center justify-between gap-2 border-b border-border px-5 py-4"
            >
                <div class="flex items-center gap-2">
                    <Trophy class="h-4.5 w-4.5 text-amber-500" />
                    <div>
                        <h2 class="font-semibold">
                            Топ-5 об’єктів за активними заявками
                        </h2>
                        <p class="text-xs text-muted-foreground">
                            Об’єкти, відсортовані за кількістю активних заявок
                        </p>
                    </div>
                </div>
                <Link
                    href="/admin/items"
                    class="text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                >
                    Усі об’єкти
                </Link>
            </div>

            <div v-if="topItems.length > 0" class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="border-b border-border text-left text-xs tracking-wide text-muted-foreground uppercase"
                        >
                            <th class="px-5 py-3 font-medium">#</th>
                            <th class="px-5 py-3 font-medium">Об’єкт</th>
                            <th class="px-5 py-3 font-medium">Дата початку</th>
                            <th class="px-5 py-3 font-medium">Активні заявки</th>
                            <th class="px-5 py-3 font-medium">Місця</th>
                            <th class="px-5 py-3 font-medium">Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(item, index) in topItems"
                            :key="item.id"
                            class="border-b border-border last:border-0 hover:bg-muted/40"
                        >
                            <td class="px-5 py-3.5">
                                <span
                                    class="flex h-7 w-7 items-center justify-center rounded-lg text-xs font-bold"
                                    :class="
                                        index === 0
                                            ? 'bg-amber-500/15 text-amber-600 dark:text-amber-400'
                                            : index === 1
                                              ? 'bg-slate-400/15 text-slate-600 dark:text-slate-300'
                                              : index === 2
                                                ? 'bg-orange-500/15 text-orange-600 dark:text-orange-400'
                                                : 'bg-muted text-muted-foreground'
                                    "
                                >
                                    {{ index + 1 }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <Link
                                    :href="`/admin/items/${item.id}/applications`"
                                    class="font-medium hover:text-indigo-600 hover:underline dark:hover:text-indigo-400"
                                >
                                    {{ item.title }}
                                </Link>
                                <p class="text-xs text-muted-foreground">
                                    {{ item.category.name }}
                                </p>
                            </td>
                            <td class="px-5 py-3.5 text-muted-foreground">
                                {{ formatDateTime(item.starts_at) }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-indigo-500/10 px-2.5 py-1 text-xs font-semibold text-indigo-600 dark:text-indigo-400"
                                >
                                    <UserRound class="h-3.5 w-3.5" />
                                    {{ item.active_applications_count }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-muted-foreground">
                                Вільно {{ item.available_spots }} із
                                {{ item.capacity }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        item.status === 'published'
                                            ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400'
                                            : item.status === 'draft'
                                              ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400'
                                              : 'bg-muted text-muted-foreground'
                                    "
                                >
                                    {{ item.status_label }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-else
                class="flex flex-col items-center gap-2 px-6 py-14 text-center"
            >
                <BarChart3 class="h-8 w-8 text-muted-foreground" />
                <p class="font-medium">Даних для статистики ще немає</p>
                <p class="text-sm text-muted-foreground">
                    Створіть об’єкти каталогу, і вони з’являться в цьому списку.
                </p>
            </div>
        </section>
    </div>
</template>
