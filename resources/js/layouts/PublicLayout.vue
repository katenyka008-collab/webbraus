<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Globe,
    Menu,
    Moon,
    ShieldCheck,
    Sun,
    UserRound,
    X,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import { useAppearance } from '@/composables/useAppearance';

const page = usePage();
const authUser = computed(
    () =>
        page.props.auth?.user as
            | { name: string; role: string }
            | null
            | undefined,
);

const { resolvedAppearance, updateAppearance } = useAppearance();
const isDark = computed(() => resolvedAppearance.value === 'dark');
const toggleTheme = (): void => {
    updateAppearance(isDark.value ? 'light' : 'dark');
};

const menuOpen = ref(false);

const links = [
    { label: 'Головна', href: '/' },
    { label: 'Каталог подій', href: '/items' },
];

const isActive = (href: string): boolean => {
    const path = page.url.split('?')[0];

    if (href === '/') {
        return path === '/';
    }

    return path === href || path.startsWith(`${href}/`);
};
</script>

<template>
    <div
        class="flex min-h-screen flex-col bg-background text-foreground antialiased"
    >
        <header
            class="sticky top-0 z-50 border-b border-border/70 bg-background/80 backdrop-blur-lg"
        >
            <div
                class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8"
            >
                <Link href="/" class="flex items-center gap-2.5">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-500 text-white shadow-lg shadow-indigo-500/25"
                    >
                        <Globe class="h-5 w-5" />
                    </span>
                    <span class="text-base font-semibold tracking-tight">
                        Веббраузери
                    </span>
                </Link>

                <nav class="hidden items-center gap-1 sm:flex">
                    <Link
                        v-for="link in links"
                        :key="link.href"
                        :href="link.href"
                        class="rounded-lg px-3 py-2 text-sm transition-colors"
                        :class="
                            isActive(link.href)
                                ? 'bg-muted font-medium text-foreground'
                                : 'text-muted-foreground hover:bg-muted hover:text-foreground'
                        "
                    >
                        {{ link.label }}
                    </Link>
                </nav>

                <div class="flex items-center gap-2">
                    <div class="hidden items-center gap-2 sm:flex">
                        <template v-if="authUser">
                            <Link
                                href="/account"
                                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                            >
                                <UserRound class="h-4 w-4" />
                                Кабінет
                            </Link>
                            <Link
                                v-if="authUser.role === 'admin'"
                                href="/admin"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-border px-3 py-1.5 text-sm font-medium transition-colors hover:bg-muted"
                            >
                                <ShieldCheck class="h-4 w-4 text-indigo-500" />
                                Адмін панель
                            </Link>
                        </template>
                        <template v-else>
                            <Link
                                href="/login"
                                class="rounded-lg px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                            >
                                Увійти
                            </Link>
                            <Link
                                href="/register"
                                class="rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-500"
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
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-border text-muted-foreground transition-colors hover:bg-muted hover:text-foreground sm:hidden"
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
                class="border-t border-border bg-background px-4 py-3 sm:hidden"
            >
                <Link
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    class="block rounded-lg px-3 py-2.5 text-sm hover:bg-muted"
                    :class="
                        isActive(link.href)
                            ? 'font-medium text-foreground'
                            : 'text-muted-foreground'
                    "
                    @click="menuOpen = false"
                >
                    {{ link.label }}
                </Link>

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

        <main class="flex flex-1 flex-col">
            <slot />
        </main>

        <footer class="border-t border-border">
            <div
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
