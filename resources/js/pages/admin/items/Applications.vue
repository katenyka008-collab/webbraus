<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CalendarDays,
    CheckCircle2,
    ClipboardList,
    Globe,
    Pencil,
    UserRound,
    Users,
} from '@lucide/vue';
import AdminTabs from '@/components/admin/AdminTabs.vue';
import { formatDateTime } from '@/lib/datetime';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Адмін панель', href: '/admin' },
            { title: 'Об’єкти каталогу', href: '/admin/items' },
            { title: 'Заявки', href: '/admin/items' },
        ],
    },
});

type ItemApplicationRow = {
    id: number;
    user_name: string;
    user_email: string;
    status: 'active' | 'cancelled';
    status_label: string;
    created_at: string | null;
};

defineProps<{
    item: {
        id: number;
        title: string;
        status: string;
        status_label: string;
        starts_at: string;
        capacity: number;
        active_applications_count: number;
        category: {
            id: number;
            name: string;
        };
    };
    applications: ItemApplicationRow[];
}>();
</script>

<template>
    <Head :title="`Заявки: ${item.title}`" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <AdminTabs />

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-400"
                >
                    <ClipboardList class="h-3.5 w-3.5" />
                    Заявки на об’єкт
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    {{ item.title }}
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ item.category.name }} · {{ item.status_label }} ·
                    {{ formatDateTime(item.starts_at) }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <Link
                    :href="`/admin/items/${item.id}/edit`"
                    class="inline-flex items-center gap-2 rounded-xl border border-border bg-card px-4 py-2 text-sm font-medium transition-colors hover:bg-muted"
                >
                    <Pencil class="h-4 w-4" />
                    Редагувати об’єкт
                </Link>
                <Link
                    href="/admin/items"
                    class="inline-flex items-center gap-2 rounded-xl border border-border bg-card px-4 py-2 text-sm font-medium transition-colors hover:bg-muted"
                >
                    <ArrowLeft class="h-4 w-4" />
                    До списку
                </Link>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div
                class="rounded-2xl border border-border bg-card p-5 shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <p class="text-sm text-muted-foreground">Усього заявок</p>
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-500"
                    >
                        <ClipboardList class="h-4.5 w-4.5" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-bold tracking-tight">
                    {{ applications.length }}
                </p>
            </div>
            <div
                class="rounded-2xl border border-border bg-card p-5 shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <p class="text-sm text-muted-foreground">Активні заявки</p>
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-500"
                    >
                        <CheckCircle2 class="h-4.5 w-4.5" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-bold tracking-tight">
                    {{ item.active_applications_count }}
                </p>
            </div>
            <div
                class="rounded-2xl border border-border bg-card p-5 shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <p class="text-sm text-muted-foreground">
                        Місткість / вільні місця
                    </p>
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-500"
                    >
                        <Users class="h-4.5 w-4.5" />
                    </span>
                </div>
                <p class="mt-2 text-3xl font-bold tracking-tight">
                    {{ item.capacity }}
                    <span class="text-base font-medium text-muted-foreground">
                        /
                        {{
                            Math.max(
                                0,
                                item.capacity - item.active_applications_count,
                            )
                        }}
                    </span>
                </p>
            </div>
        </div>

        <section
            class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
        >
            <div class="flex items-center gap-2 border-b border-border px-5 py-4">
                <Globe class="h-4 w-4 text-indigo-500" />
                <h2 class="font-semibold">Подані заявки</h2>
            </div>

            <div v-if="applications.length > 0" class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="border-b border-border text-left text-xs tracking-wide text-muted-foreground uppercase"
                        >
                            <th class="px-5 py-3 font-medium">Учасник</th>
                            <th class="px-5 py-3 font-medium">Подано</th>
                            <th class="px-5 py-3 font-medium">Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="application in applications"
                            :key="application.id"
                            class="border-b border-border last:border-0 hover:bg-muted/40"
                        >
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-cyan-500 text-white"
                                    >
                                        <UserRound class="h-4 w-4" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-medium">
                                            {{ application.user_name }}
                                        </p>
                                        <p
                                            class="truncate text-xs text-muted-foreground"
                                        >
                                            {{ application.user_email }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-muted-foreground">
                                <span class="inline-flex items-center gap-1.5">
                                    <CalendarDays class="h-3.5 w-3.5" />
                                    {{ formatDateTime(application.created_at) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        application.status === 'active'
                                            ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400'
                                            : 'bg-muted text-muted-foreground'
                                    "
                                >
                                    {{ application.status_label }}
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
                <ClipboardList class="h-8 w-8 text-muted-foreground" />
                <p class="font-medium">Заявок ще немає</p>
                <p class="text-sm text-muted-foreground">
                    Щойно користувачі подадуть заявки на цей об’єкт, вони
                    з’являться тут.
                </p>
            </div>
        </section>
    </div>
</template>
