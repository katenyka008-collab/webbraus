<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CalendarPlus } from '@lucide/vue';
import AdminTabs from '@/components/admin/AdminTabs.vue';
import ItemForm from '@/components/admin/ItemForm.vue';
import type { Category } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Адмін панель', href: '/admin' },
            { title: 'Об’єкти каталогу', href: '/admin/items' },
            { title: 'Створення', href: '/admin/items/create' },
        ],
    },
});

defineProps<{
    categories: Category[];
    old?: Record<string, unknown>;
}>();
</script>

<template>
    <Head title="Новий об’єкт каталогу" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <AdminTabs />

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-400"
                >
                    <CalendarPlus class="h-3.5 w-3.5" />
                    Створення об’єкта
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    Новий об’єкт каталогу
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Заповніть інформацію про подію, воркшоп або інший об’єкт
                    каталогу.
                </p>
            </div>

            <Link
                href="/admin/items"
                class="inline-flex items-center gap-2 rounded-xl border border-border bg-card px-4 py-2 text-sm font-medium transition-colors hover:bg-muted"
            >
                <ArrowLeft class="h-4 w-4" />
                До списку об’єктів
            </Link>
        </div>

        <ItemForm mode="create" :categories="categories" :old="old" />
    </div>
</template>
