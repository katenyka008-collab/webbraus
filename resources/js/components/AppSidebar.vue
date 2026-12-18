<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    BookOpen,
    CalendarRange,
    CircleUserRound,
    FolderGit2,
    Globe,
    ShieldCheck,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import type { NavItem, User } from '@/types';

const page = usePage();
const isAdmin = computed(
    () => (page.props.auth.user as User | undefined)?.role === 'admin',
);

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        {
            title: 'Каталог',
            href: '/items',
            icon: Globe,
        },
        {
            title: 'Акаунт',
            href: '/account',
            icon: CircleUserRound,
        },
    ];

    if (isAdmin.value) {
        items.push(
            {
                title: 'Користувачі',
                href: '/admin',
                icon: ShieldCheck,
            },
            {
                title: 'Об’єкти каталогу',
                href: '/admin/items',
                icon: CalendarRange,
            },
            {
                title: 'Статистика',
                href: '/admin/statistics',
                icon: BarChart3,
            },
        );
    }

    return items;
});

const footerNavItems: NavItem[] = [
    {
        title: 'Репозиторій',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Документація',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="'/account'">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
