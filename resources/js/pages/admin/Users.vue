<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    BadgeCheck,
    CheckCircle2,
    MailWarning,
    Search,
    ShieldCheck,
    ShieldMinus,
    ShieldPlus,
    Trash2,
    UserRound,
    Users,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import AdminTabs from '@/components/admin/AdminTabs.vue';
import type { User } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Адмін панель',
                href: '/admin',
            },
        ],
    },
});

type ManagedUser = {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'user';
    role_label: string;
    email_verified: boolean;
    created_at: string | null;
};

const props = defineProps<{
    users: ManagedUser[];
    stats: {
        total: number;
        admins: number;
        verified: number;
        unverified: number;
    };
}>();

const page = usePage();
const currentUserId = computed(
    () => (page.props.auth.user as User | undefined)?.id,
);
const errors = computed(() => page.props.errors as Record<string, string>);

const search = ref('');
const roleFilter = ref<'all' | 'admin' | 'user'>('all');

const roleFilters = [
    { value: 'all', label: 'Усі' },
    { value: 'admin', label: 'Адміністратори' },
    { value: 'user', label: 'Користувачі' },
] as const;

const filteredUsers = computed(() => {
    const term = search.value.trim().toLowerCase();

    return props.users.filter((user) => {
        const matchesRole =
            roleFilter.value === 'all' || user.role === roleFilter.value;
        const matchesSearch =
            term === '' ||
            user.name.toLowerCase().includes(term) ||
            user.email.toLowerCase().includes(term);

        return matchesRole && matchesSearch;
    });
});

const statCards = computed(() => [
    {
        label: 'Усього користувачів',
        value: props.stats.total,
        icon: Users,
        color: 'text-indigo-500 bg-indigo-500/10',
    },
    {
        label: 'Адміністратори',
        value: props.stats.admins,
        icon: ShieldCheck,
        color: 'text-violet-500 bg-violet-500/10',
    },
    {
        label: 'Пошта підтверджена',
        value: props.stats.verified,
        icon: BadgeCheck,
        color: 'text-emerald-500 bg-emerald-500/10',
    },
    {
        label: 'Без підтвердження',
        value: props.stats.unverified,
        icon: MailWarning,
        color: 'text-amber-500 bg-amber-500/10',
    },
]);

const initials = (name: string): string =>
    name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');

const registeredAt = (value: string | null): string => {
    if (!value) {
        return '—';
    }

    return new Intl.DateTimeFormat('uk-UA', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    }).format(new Date(value));
};

const isSelf = (user: ManagedUser): boolean => user.id === currentUserId.value;

const toggleRole = (user: ManagedUser): void => {
    const nextRole = user.role === 'admin' ? 'user' : 'admin';

    if (
        nextRole === 'user' &&
        !window.confirm(
            `Зняти роль адміністратора з користувача ${user.name}?`,
        )
    ) {
        return;
    }

    router.patch(
        `/admin/users/${user.id}/role`,
        { role: nextRole },
        { preserveScroll: true },
    );
};

const destroyUser = (user: ManagedUser): void => {
    if (window.confirm(`Видалити акаунт ${user.name} (${user.email})?`)) {
        router.delete(`/admin/users/${user.id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Панель адміністратора" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <AdminTabs />

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-400"
                >
                    <ShieldCheck class="h-3.5 w-3.5" />
                    Адміністрування
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    Панель адміністратора
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Керуйте користувачами, ролями та доступом до системи.
                </p>
            </div>

            <Link
                href="/account"
                class="inline-flex items-center gap-2 rounded-xl border border-border bg-card px-4 py-2 text-sm font-medium transition-colors hover:bg-muted"
            >
                <ArrowLeft class="h-4 w-4" />
                До акаунта
            </Link>
        </div>

        <div
            v-if="errors.role || errors.user"
            class="rounded-xl border border-red-500/30 bg-red-500/5 p-4 text-sm text-red-600 dark:text-red-400"
        >
            {{ errors.role ?? errors.user }}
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

        <!-- Users -->
        <section
            class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
        >
            <div
                class="flex flex-col gap-4 border-b border-border p-5 lg:flex-row lg:items-center lg:justify-between"
            >
                <div>
                    <h2 class="font-semibold">Користувачі</h2>
                    <p class="text-xs text-muted-foreground">
                        Показано {{ filteredUsers.length }} із
                        {{ users.length }}
                    </p>
                </div>

                <div
                    class="flex flex-col gap-3 sm:flex-row sm:items-center"
                >
                    <div
                        class="inline-flex rounded-xl border border-border bg-muted/50 p-1 text-xs"
                    >
                        <button
                            v-for="option in roleFilters"
                            :key="option.value"
                            type="button"
                            class="rounded-lg px-3 py-1.5 font-medium transition-colors"
                            :class="
                                roleFilter === option.value
                                    ? 'bg-card text-foreground shadow-sm'
                                    : 'text-muted-foreground hover:text-foreground'
                            "
                            @click="roleFilter = option.value"
                        >
                            {{ option.label }}
                        </button>
                    </div>

                    <div class="relative">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Пошук за ім’ям або поштою"
                            class="h-9 w-full rounded-xl border border-border bg-background pr-3 pl-9 text-sm outline-none placeholder:text-muted-foreground focus:border-indigo-500/60 sm:w-64"
                        />
                    </div>
                </div>
            </div>

            <!-- Desktop table -->
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="border-b border-border text-left text-xs tracking-wide text-muted-foreground uppercase"
                        >
                            <th class="px-5 py-3 font-medium">Користувач</th>
                            <th class="px-5 py-3 font-medium">Роль</th>
                            <th class="px-5 py-3 font-medium">Пошта</th>
                            <th class="px-5 py-3 font-medium">Реєстрація</th>
                            <th class="px-5 py-3 text-right font-medium">
                                Дії
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="user in filteredUsers"
                            :key="user.id"
                            class="border-b border-border last:border-0 hover:bg-muted/40"
                        >
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-xs font-bold text-white"
                                        :class="
                                            user.role === 'admin'
                                                ? 'bg-gradient-to-br from-indigo-600 to-violet-500'
                                                : 'bg-gradient-to-br from-slate-500 to-slate-700'
                                        "
                                    >
                                        {{ initials(user.name) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p
                                            class="flex items-center gap-2 font-medium"
                                        >
                                            {{ user.name }}
                                            <span
                                                v-if="isSelf(user)"
                                                class="rounded-full bg-muted px-2 py-0.5 text-[10px] font-medium text-muted-foreground"
                                            >
                                                Це ви
                                            </span>
                                        </p>
                                        <p
                                            class="truncate text-xs text-muted-foreground"
                                        >
                                            {{ user.email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        user.role === 'admin'
                                            ? 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400'
                                            : 'bg-muted text-muted-foreground'
                                    "
                                >
                                    <ShieldCheck
                                        v-if="user.role === 'admin'"
                                        class="h-3.5 w-3.5"
                                    />
                                    <UserRound v-else class="h-3.5 w-3.5" />
                                    {{ user.role_label }}
                                </span>
                            </td>

                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs"
                                    :class="
                                        user.email_verified
                                            ? 'text-emerald-600 dark:text-emerald-400'
                                            : 'text-amber-600 dark:text-amber-400'
                                    "
                                >
                                    <CheckCircle2
                                        v-if="user.email_verified"
                                        class="h-4 w-4"
                                    />
                                    <MailWarning v-else class="h-4 w-4" />
                                    {{
                                        user.email_verified
                                            ? 'Підтверджена'
                                            : 'Очікує'
                                    }}
                                </span>
                            </td>

                            <td class="px-5 py-3.5 text-muted-foreground">
                                {{ registeredAt(user.created_at) }}
                            </td>

                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-border px-2.5 py-1.5 text-xs font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50"
                                        :class="
                                            user.role === 'admin'
                                                ? 'hover:border-amber-500/40 hover:bg-amber-500/10 hover:text-amber-600'
                                                : 'hover:border-indigo-500/40 hover:bg-indigo-500/10 hover:text-indigo-600'
                                        "
                                        :disabled="isSelf(user)"
                                        :title="
                                            isSelf(user)
                                                ? 'Не можна змінити власну роль'
                                                : undefined
                                        "
                                        @click="toggleRole(user)"
                                    >
                                        <ShieldMinus
                                            v-if="user.role === 'admin'"
                                            class="h-3.5 w-3.5"
                                        />
                                        <ShieldPlus v-else class="h-3.5 w-3.5" />
                                        {{
                                            user.role === 'admin'
                                                ? 'Зняти адміна'
                                                : 'Зробити адміном'
                                        }}
                                    </button>

                                    <button
                                        type="button"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border text-muted-foreground transition-colors hover:border-red-500/40 hover:bg-red-500/10 hover:text-red-600 disabled:cursor-not-allowed disabled:opacity-50"
                                        :disabled="isSelf(user)"
                                        title="Видалити користувача"
                                        @click="destroyUser(user)"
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
            <ul class="divide-y divide-border md:hidden">
                <li
                    v-for="user in filteredUsers"
                    :key="user.id"
                    class="space-y-3 p-4"
                >
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-bold text-white"
                            :class="
                                user.role === 'admin'
                                    ? 'bg-gradient-to-br from-indigo-600 to-violet-500'
                                    : 'bg-gradient-to-br from-slate-500 to-slate-700'
                            "
                        >
                            {{ initials(user.name) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">
                                {{ user.name }}
                            </p>
                            <p class="truncate text-xs text-muted-foreground">
                                {{ user.email }}
                            </p>
                        </div>
                        <span
                            class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium"
                            :class="
                                user.role === 'admin'
                                    ? 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400'
                                    : 'bg-muted text-muted-foreground'
                            "
                        >
                            {{ user.role_label }}
                        </span>
                    </div>

                    <div
                        class="flex items-center justify-between text-xs text-muted-foreground"
                    >
                        <span>
                            Реєстрація: {{ registeredAt(user.created_at) }}
                        </span>
                        <span
                            :class="
                                user.email_verified
                                    ? 'text-emerald-600 dark:text-emerald-400'
                                    : 'text-amber-600 dark:text-amber-400'
                            "
                        >
                            {{
                                user.email_verified
                                    ? 'Пошта підтверджена'
                                    : 'Пошта не підтверджена'
                            }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <button
                            type="button"
                            class="flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-border px-3 py-2 text-xs font-medium transition-colors disabled:opacity-50"
                            :disabled="isSelf(user)"
                            @click="toggleRole(user)"
                        >
                            <ShieldMinus
                                v-if="user.role === 'admin'"
                                class="h-3.5 w-3.5"
                            />
                            <ShieldPlus v-else class="h-3.5 w-3.5" />
                            {{
                                user.role === 'admin'
                                    ? 'Зняти адміна'
                                    : 'Зробити адміном'
                            }}
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center justify-center rounded-lg border border-border px-3 py-2 text-xs text-muted-foreground transition-colors hover:border-red-500/40 hover:text-red-600 disabled:opacity-50"
                            :disabled="isSelf(user)"
                            @click="destroyUser(user)"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </li>
            </ul>

            <div
                v-if="filteredUsers.length === 0"
                class="flex flex-col items-center gap-2 px-6 py-12 text-center"
            >
                <Users class="h-8 w-8 text-muted-foreground" />
                <p class="font-medium">Користувачів не знайдено</p>
                <p class="text-sm text-muted-foreground">
                    Змініть пошуковий запит або фільтр ролі.
                </p>
            </div>
        </section>

        <!-- Roles legend -->
        <section
            class="grid gap-4 rounded-2xl border border-border bg-muted/40 p-5 sm:grid-cols-2"
        >
            <div class="flex gap-3">
                <span
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-500/10 text-indigo-500"
                >
                    <ShieldCheck class="h-4.5 w-4.5" />
                </span>
                <div>
                    <p class="text-sm font-semibold">Адміністратор</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-muted-foreground">
                        Доступ до панелі, зміна ролей і видалення користувачів.
                    </p>
                </div>
            </div>
            <div class="flex gap-3">
                <span
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground"
                >
                    <UserRound class="h-4.5 w-4.5" />
                </span>
                <div>
                    <p class="text-sm font-semibold">Користувач</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-muted-foreground">
                        Особистий кабінет, профіль, безпека та налаштування
                        вигляду.
                    </p>
                </div>
            </div>
        </section>
    </div>
</template>
