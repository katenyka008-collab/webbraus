<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, PencilLine } from '@lucide/vue';
import AdminTabs from '@/components/admin/AdminTabs.vue';
import ItemForm from '@/components/admin/ItemForm.vue';
import type { Category } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Адмін панель', href: '/admin' },
            { title: 'Об’єкти каталогу', href: '/admin/items' },
            { title: 'Редагування', href: '/admin/items' },
        ],
    },
});

defineProps<{
    categories: Category[];
    old?: Record<string, unknown>;
    item: {
        id: number;
        title: string;
        description: string;
        category_id: number;
        starts_at: string;
        ends_at: string;
        capacity: number;
        status: string;
        image_url: string | null;
        active_applications_count: number;
    };
}>();
</script>

<template>
    <Head :title="`Редагування: ${item.title}`" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <AdminTabs />

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-400"
                >
                    <PencilLine class="h-3.5 w-3.5" />
                    Редагування
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    {{ item.title }}
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Оновіть інформацію про об’єкт, розклад або зображення.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <Link
                    :href="`/admin/items/${item.id}/applications`"
                    class="inline-flex items-center gap-2 rounded-xl border border-border bg-card px-4 py-2 text-sm font-medium transition-colors hover:bg-muted"
                >
                    Заявки ({{ item.active_applications_count }})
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

        <ItemForm
            mode="edit"
            :categories="categories"
            :item="item"
            :old="old"
        />
    </div>
</template>
