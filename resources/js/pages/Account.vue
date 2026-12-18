<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    BadgeCheck,
    CalendarDays,
    CheckCircle2,
    ClipboardList,
    KeyRound,
    Mail,
    Palette,
    Settings,
    ShieldCheck,
    Trash2,
    UserRound,
} from '@lucide/vue';
import { computed } from 'vue';
import { formatDateTime } from '@/lib/datetime';
import type { User } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Акаунт',
                href: '/account',
            },
        ],
    },
});

const props = defineProps<{
    roleLabel: string;
    capabilities: Array<{
        title: string;
        description: string;
        adminOnly: boolean;
    }>;
    memberSince: string | null;
    verified: boolean;
    applications: Array<{
        id: number;
        item_id: number;
        item_title: string;
        item_starts_at: string;
        created_at: string | null;
        status: 'active' | 'cancelled';
        status_label: string;
    }>;
}>();

const page = usePage();
const user = computed<User>(() => page.props.auth.user as User);
const isAdmin = computed(() => user.value.role === 'admin');

const initials = computed(() =>
    user.value.name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join(''),
);

const memberSinceLabel = computed(() => {
    if (!props.memberSince) {
        return '—';
    }

    return new Intl.DateTimeFormat('uk-UA', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(props.memberSince));
});

const quickLinks = computed(() => {
    const links = [
        {
            title: 'Профіль',
            description: 'Ім’я та електронна пошта',
            href: '/settings/profile',
            icon: UserRound,
        },
        {
            title: 'Безпека',
            description: 'Пароль, 2FA та парольні ключі',
            href: '/settings/security',
            icon: KeyRound,
        },
        {
            title: 'Вигляд',
            description: 'Світла або темна тема',
            href: '/settings/appearance',
            icon: Palette,
        },
    ];

    return links;
});

const cancelApplication = (itemId: number, itemTitle: string): void => {
    if (window.confirm(`Скасувати заявку на «${itemTitle}»?`)) {
        router.delete(`/items/${itemId}/application`, {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Мій акаунт" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Мій акаунт</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Керуйте профілем, безпекою та доступними можливостями.
                </p>
            </div>

            <Link
                v-if="isAdmin"
                href="/admin"
                class="inline-flex items-center gap-2 rounded-xl bg-foreground px-4 py-2 text-sm font-medium text-background transition-transform hover:-translate-y-0.5"
            >
                <ShieldCheck class="h-4 w-4" />
                Панель адміністратора
                <ArrowUpRight class="h-3.5 w-3.5" />
            </Link>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <!-- Profile -->
                <section
                    class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
                >
                    <div
                        class="h-24 bg-gradient-to-r from-indigo-500 via-sky-500 to-cyan-400"
                    />
                    <div class="px-6 pb-6">
                        <div class="-mt-10">
                            <span
                                class="flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-card bg-gradient-to-br from-indigo-600 to-cyan-500 text-2xl font-bold text-white shadow-lg"
                            >
                                {{ initials }}
                            </span>
                        </div>
                        <div class="mt-3">
                            <h2 class="text-xl font-semibold">
                                {{ user.name }}
                            </h2>
                            <p class="text-sm text-muted-foreground">
                                {{ user.email }}
                            </p>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium"
                                :class="
                                    isAdmin
                                        ? 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400'
                                        : 'bg-muted text-muted-foreground'
                                "
                            >
                                <ShieldCheck v-if="isAdmin" class="h-3.5 w-3.5" />
                                <UserRound v-else class="h-3.5 w-3.5" />
                                {{ roleLabel }}
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium"
                                :class="
                                    verified
                                        ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400'
                                        : 'bg-amber-500/10 text-amber-600 dark:text-amber-400'
                                "
                            >
                                <BadgeCheck class="h-3.5 w-3.5" />
                                {{ verified ? 'Пошта підтверджена' : 'Пошта не підтверджена' }}
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-muted px-3 py-1 text-xs font-medium text-muted-foreground"
                            >
                                <CalendarDays class="h-3.5 w-3.5" />
                                З нами з {{ memberSinceLabel }}
                            </span>
                        </div>
                    </div>
                </section>

                <!-- Applications -->
                <section
                    class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-2 border-b border-border px-6 py-4"
                    >
                        <div class="flex items-center gap-2">
                            <ClipboardList class="h-5 w-5 text-indigo-500" />
                            <div>
                                <h2 class="font-semibold">Мої заявки</h2>
                                <p class="text-xs text-muted-foreground">
                                    Подані заявки на події та воркшопи каталогу
                                </p>
                            </div>
                        </div>
                        <Link
                            href="/items"
                            class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                        >
                            До каталогу
                            <ArrowUpRight class="h-3.5 w-3.5" />
                        </Link>
                    </div>

                    <div v-if="applications.length > 0" class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr
                                    class="border-b border-border text-left text-xs tracking-wide text-muted-foreground uppercase"
                                >
                                    <th class="px-6 py-3 font-medium">
                                        Подія
                                    </th>
                                    <th class="px-6 py-3 font-medium">
                                        Подано
                                    </th>
                                    <th class="px-6 py-3 font-medium">
                                        Статус
                                    </th>
                                    <th
                                        class="px-6 py-3 text-right font-medium"
                                    >
                                        Дії
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="application in applications"
                                    :key="application.id"
                                    class="border-b border-border last:border-0 hover:bg-muted/40"
                                >
                                    <td class="px-6 py-3.5">
                                        <Link
                                            :href="`/items/${application.item_id}`"
                                            class="font-medium hover:text-indigo-600 hover:underline dark:hover:text-indigo-400"
                                        >
                                            {{ application.item_title }}
                                        </Link>
                                        <p
                                            class="mt-0.5 text-xs text-muted-foreground"
                                        >
                                            Початок:
                                            {{
                                                formatDateTime(
                                                    application.item_starts_at,
                                                )
                                            }}
                                        </p>
                                    </td>
                                    <td
                                        class="px-6 py-3.5 text-muted-foreground"
                                    >
                                        {{
                                            formatDateTime(
                                                application.created_at,
                                            )
                                        }}
                                    </td>
                                    <td class="px-6 py-3.5">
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
                                    <td class="px-6 py-3.5">
                                        <div
                                            class="flex items-center justify-end"
                                        >
                                            <button
                                                v-if="
                                                    application.status ===
                                                    'active'
                                                "
                                                type="button"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-border px-2.5 py-1.5 text-xs font-medium transition-colors hover:border-red-500/40 hover:bg-red-500/10 hover:text-red-600"
                                                @click="
                                                    cancelApplication(
                                                        application.item_id,
                                                        application.item_title,
                                                    )
                                                "
                                            >
                                                <Trash2
                                                    class="h-3.5 w-3.5"
                                                />
                                                Скасувати
                                            </button>
                                            <span
                                                v-else
                                                class="text-xs text-muted-foreground"
                                            >
                                                —
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div
                        v-else
                        class="flex flex-col items-center gap-2 px-6 py-12 text-center"
                    >
                        <ClipboardList
                            class="h-8 w-8 text-muted-foreground"
                        />
                        <p class="font-medium">У вас ще немає заявок</p>
                        <p class="text-sm text-muted-foreground">
                            Перегляньте каталог подій і подайте першу заявку.
                        </p>
                        <Link
                            href="/items"
                            class="mt-2 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-500"
                        >
                            Перейти до каталогу
                            <ArrowUpRight class="h-4 w-4" />
                        </Link>
                    </div>
                </section>

                <!-- Capabilities -->
                <section
                    class="rounded-2xl border border-border bg-card p-6 shadow-sm"
                >
                    <div class="flex items-center gap-2">
                        <ShieldCheck class="h-5 w-5 text-indigo-500" />
                        <h2 class="font-semibold">Ваші можливості</h2>
                    </div>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Набір прав визначається роллю, яку призначив
                        адміністратор.
                    </p>

                    <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                        <li
                            v-for="capability in capabilities"
                            :key="capability.title"
                            class="flex gap-3 rounded-xl border border-border bg-muted/40 p-4"
                        >
                            <CheckCircle2
                                class="mt-0.5 h-4.5 w-4.5 shrink-0"
                                :class="
                                    capability.adminOnly
                                        ? 'text-indigo-500'
                                        : 'text-emerald-500'
                                "
                            />
                            <div>
                                <p class="text-sm font-medium">
                                    {{ capability.title }}
                                </p>
                                <p
                                    class="mt-0.5 text-xs leading-relaxed text-muted-foreground"
                                >
                                    {{ capability.description }}
                                </p>
                            </div>
                        </li>
                    </ul>

                    <p
                        v-if="!isAdmin"
                        class="mt-4 rounded-xl border border-dashed border-border p-3 text-xs leading-relaxed text-muted-foreground"
                    >
                        Потрібні розширені права? Зверніться до адміністратора —
                        він може призначити роль «Адміністратор».
                    </p>
                </section>
            </div>

            <aside class="space-y-6">
                <!-- Quick links -->
                <section
                    class="rounded-2xl border border-border bg-card p-2 shadow-sm"
                >
                    <h2 class="px-3 pt-2 pb-1 text-sm font-semibold">
                        Швидкі дії
                    </h2>
                    <Link
                        v-for="link in quickLinks"
                        :key="link.href"
                        :href="link.href"
                        class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors hover:bg-muted"
                    >
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground transition-colors group-hover:bg-indigo-500 group-hover:text-white"
                        >
                            <component :is="link.icon" class="h-4 w-4" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-medium">
                                {{ link.title }}
                            </span>
                            <span
                                class="block truncate text-xs text-muted-foreground"
                            >
                                {{ link.description }}
                            </span>
                        </span>
                        <ArrowUpRight
                            class="h-4 w-4 shrink-0 text-muted-foreground"
                        />
                    </Link>
                </section>

                <!-- Account details -->
                <section
                    class="rounded-2xl border border-border bg-card p-5 shadow-sm"
                >
                    <h2 class="text-sm font-semibold">Дані акаунта</h2>
                    <dl class="mt-3 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt
                                class="flex items-center gap-2 text-muted-foreground"
                            >
                                <Mail class="h-4 w-4" />
                                Пошта
                            </dt>
                            <dd class="truncate font-medium">
                                {{ user.email }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt
                                class="flex items-center gap-2 text-muted-foreground"
                            >
                                <ShieldCheck class="h-4 w-4" />
                                Роль
                            </dt>
                            <dd class="font-medium">{{ roleLabel }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt
                                class="flex items-center gap-2 text-muted-foreground"
                            >
                                <Settings class="h-4 w-4" />
                                ID
                            </dt>
                            <dd class="font-medium">#{{ user.id }}</dd>
                        </div>
                    </dl>
                </section>

                <!-- Admin CTA -->
                <section
                    v-if="isAdmin"
                    class="rounded-2xl border border-indigo-500/30 bg-gradient-to-br from-indigo-500/10 to-cyan-500/5 p-5"
                >
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500 text-white shadow-sm"
                    >
                        <ShieldCheck class="h-5 w-5" />
                    </span>
                    <h2 class="mt-3 font-semibold">Ви адміністратор</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Керуйте користувачами, ролями та доступом до системи.
                    </p>
                    <Link
                        href="/admin"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-500"
                    >
                        Відкрити панель
                        <ArrowUpRight class="h-4 w-4" />
                    </Link>
                </section>
            </aside>
        </div>
    </div>
</template>
