<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { BarChart3, CalendarRange, Users } from '@lucide/vue';
import { computed } from 'vue';

const page = usePage();

const currentPath = computed(() => page.url.split('?')[0]);

const tabs = [
    { label: 'Користувачі', href: '/admin', icon: Users, match: '/admin' },
    {
        label: 'Об’єкти каталогу',
        href: '/admin/items',
        icon: CalendarRange,
        match: '/admin/items',
    },
    {
        label: 'Статистика',
        href: '/admin/statistics',
        icon: BarChart3,
        match: '/admin/statistics',
    },
];

const isActive = (match: string): boolean => {
    if (match === '/admin') {
        return (
            currentPath.value === '/admin' ||
            currentPath.value.startsWith('/admin/users')
        );
    }

    return currentPath.value.startsWith(match);
};
</script>

<template>
    <nav
        class="inline-flex flex-wrap items-center gap-1 rounded-xl border border-border bg-card p-1 shadow-sm"
        aria-label="Навігація адмін панелі"
    >
        <Link
            v-for="tab in tabs"
            :key="tab.href"
            :href="tab.href"
            class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-sm font-medium transition-colors"
            :class="
                isActive(tab.match)
                    ? 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400'
                    : 'text-muted-foreground hover:bg-muted hover:text-foreground'
            "
        >
            <component :is="tab.icon" class="h-4 w-4" />
            {{ tab.label }}
        </Link>
    </nav>
</template>
