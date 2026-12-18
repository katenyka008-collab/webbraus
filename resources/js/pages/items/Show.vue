<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CalendarDays,
    CheckCircle2,
    Clock,
    Globe,
    Users,
    XCircle,
} from '@lucide/vue';
import { computed } from 'vue';
import { formatDateTime } from '@/lib/datetime';
import type { ItemSummary } from '@/types';

const props = defineProps<{
    item: ItemSummary & {
        creator: {
            name: string;
        };
    };
    hasActiveApplication: boolean;
    canApply: boolean;
}>();

const page = usePage();

const authUser = computed(
    () =>
        page.props.auth?.user as
            | { id: number; name: string; role: string }
            | null
            | undefined,
);

const errors = computed(() => page.props.errors as Record<string, string>);

const applyForm = useForm({});
const cancelForm = useForm({});

const apply = (): void => {
    applyForm.post(`/items/${props.item.id}/application`, {
        preserveScroll: true,
    });
};

const cancel = (): void => {
    if (window.confirm(`Скасувати заявку на «${props.item.title}»?`)) {
        cancelForm.delete(`/items/${props.item.id}/application`, {
            preserveScroll: true,
        });
    }
};

const isPast = computed(() => new Date(props.item.starts_at) <= new Date());
const isFull = computed(() => props.item.available_spots <= 0);
</script>

<template>
    <Head :title="item.title" />

    <div
        class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6 lg:px-8"
    >
        <div>
            <Link
                href="/items"
                class="inline-flex items-center gap-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
            >
                <ArrowLeft class="h-4 w-4" />
                До каталогу
            </Link>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Main -->
            <article class="space-y-6 lg:col-span-2">
                <div
                    class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
                >
                    <div class="relative h-56 bg-muted sm:h-72">
                        <img
                            v-if="item.image_url"
                            :src="item.image_url"
                            :alt="item.title"
                            class="h-full w-full object-cover"
                        />
                        <div
                            v-else
                            class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-500/20 via-sky-500/10 to-cyan-500/20"
                        >
                            <Globe class="h-16 w-16 text-indigo-500/50" />
                        </div>
                        <span
                            class="absolute top-4 left-4 rounded-full bg-background/90 px-3 py-1.5 text-xs font-medium text-indigo-600 shadow-sm backdrop-blur dark:text-indigo-400"
                        >
                            {{ item.category.name }}
                        </span>
                    </div>

                    <div class="p-6">
                        <h1
                            class="text-2xl font-bold tracking-tight text-balance sm:text-3xl"
                        >
                            {{ item.title }}
                        </h1>
                        <p
                            class="mt-4 leading-relaxed whitespace-pre-line text-muted-foreground"
                        >
                            {{ item.description }}
                        </p>
                    </div>
                </div>

                <section
                    class="rounded-2xl border border-border bg-card p-6 shadow-sm"
                >
                    <h2 class="font-semibold">Про подію</h2>
                    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="flex gap-3 rounded-xl bg-muted/40 p-4">
                            <CalendarDays class="mt-0.5 h-5 w-5 shrink-0 text-indigo-500" />
                            <div>
                                <dt class="text-xs text-muted-foreground">
                                    Початок
                                </dt>
                                <dd class="mt-0.5 text-sm font-medium">
                                    {{ formatDateTime(item.starts_at) }}
                                </dd>
                            </div>
                        </div>
                        <div class="flex gap-3 rounded-xl bg-muted/40 p-4">
                            <Clock class="mt-0.5 h-5 w-5 shrink-0 text-sky-500" />
                            <div>
                                <dt class="text-xs text-muted-foreground">
                                    Завершення
                                </dt>
                                <dd class="mt-0.5 text-sm font-medium">
                                    {{ formatDateTime(item.ends_at) }}
                                </dd>
                            </div>
                        </div>
                        <div class="flex gap-3 rounded-xl bg-muted/40 p-4">
                            <Users class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" />
                            <div>
                                <dt class="text-xs text-muted-foreground">
                                    Місткість
                                </dt>
                                <dd class="mt-0.5 text-sm font-medium">
                                    {{ item.capacity }} місць
                                </dd>
                            </div>
                        </div>
                        <div class="flex gap-3 rounded-xl bg-muted/40 p-4">
                            <CheckCircle2 class="mt-0.5 h-5 w-5 shrink-0 text-cyan-500" />
                            <div>
                                <dt class="text-xs text-muted-foreground">
                                    Організатор
                                </dt>
                                <dd class="mt-0.5 text-sm font-medium">
                                    {{ item.creator.name }}
                                </dd>
                            </div>
                        </div>
                    </dl>
                </section>
            </article>

            <!-- Sidebar -->
            <aside class="space-y-4">
                <section
                    class="rounded-2xl border border-border bg-card p-6 shadow-sm"
                >
                    <h2 class="font-semibold">Заявка на участь</h2>

                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted-foreground">Активних заявок</dt>
                            <dd class="font-semibold">
                                {{ item.active_applications_count }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted-foreground">Місткість</dt>
                            <dd class="font-semibold">{{ item.capacity }}</dd>
                        </div>
                        <div
                            class="flex items-center justify-between gap-3 border-t border-border pt-3"
                        >
                            <dt class="text-muted-foreground">Вільних місць</dt>
                            <dd
                                class="text-lg font-bold"
                                :class="
                                    item.available_spots > 0
                                        ? 'text-emerald-600 dark:text-emerald-400'
                                        : 'text-red-600 dark:text-red-400'
                                "
                            >
                                {{ item.available_spots }}
                            </dd>
                        </div>
                    </dl>

                    <div
                        v-if="errors.application"
                        class="mt-4 rounded-xl border border-red-500/30 bg-red-500/5 p-3 text-sm text-red-600 dark:text-red-400"
                    >
                        {{ errors.application }}
                    </div>

                    <div class="mt-5">
                        <!-- Guest -->
                        <template v-if="!authUser">
                            <Link
                                href="/login"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-indigo-500"
                            >
                                Увійти, щоб подати заявку
                            </Link>
                            <p
                                class="mt-2 text-center text-xs text-muted-foreground"
                            >
                                Ще не маєте акаунта?
                                <Link
                                    href="/register"
                                    class="font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                                >
                                    Зареєструватися
                                </Link>
                            </p>
                        </template>

                        <!-- Active application -->
                        <template v-else-if="hasActiveApplication">
                            <div
                                class="flex items-start gap-2 rounded-xl border border-emerald-500/30 bg-emerald-500/5 p-3 text-sm"
                            >
                                <CheckCircle2
                                    class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500"
                                />
                                <p>
                                    Ви подали заявку на цю подію. Статус заявки
                                    можна переглянути в
                                    <Link
                                        href="/account"
                                        class="font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                                    >
                                        особистому кабінеті
                                    </Link>
                                    .
                                </p>
                            </div>
                            <button
                                type="button"
                                class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-border px-4 py-2.5 text-sm font-medium transition-colors hover:border-red-500/40 hover:bg-red-500/10 hover:text-red-600 disabled:opacity-50"
                                :disabled="cancelForm.processing"
                                @click="cancel"
                            >
                                <XCircle class="h-4 w-4" />
                                Скасувати заявку
                            </button>
                        </template>

                        <!-- Can apply -->
                        <template v-else-if="canApply">
                            <button
                                type="button"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-indigo-500 disabled:opacity-50"
                                :disabled="applyForm.processing"
                                @click="apply"
                            >
                                <CheckCircle2 class="h-4 w-4" />
                                Подати заявку
                            </button>
                            <p
                                class="mt-2 text-center text-xs text-muted-foreground"
                            >
                                Заявку можна скасувати в будь-який момент.
                            </p>
                        </template>

                        <!-- Cannot apply -->
                        <template v-else>
                            <div
                                class="flex items-start gap-2 rounded-xl border border-border bg-muted/50 p-3 text-sm text-muted-foreground"
                            >
                                <XCircle class="mt-0.5 h-4 w-4 shrink-0" />
                                <p>
                                    {{
                                        isPast
                                            ? 'Подія вже розпочалася, тому подати заявку неможливо.'
                                            : isFull
                                              ? 'Усі місця вже зайняті.'
                                              : 'Зараз подати заявку неможливо.'
                                    }}
                                </p>
                            </div>
                        </template>
                    </div>
                </section>

                <section
                    class="rounded-2xl border border-border bg-muted/40 p-5 text-sm text-muted-foreground"
                >
                    <p>
                        <strong class="font-semibold text-foreground"
                            >Як це працює:</strong
                        >
                        заявка активна одразу після подання. Якщо ви скасуєте її,
                        місце звільниться для інших учасників, а ви зможете
                        подати заявку повторно, доки є вільні місця.
                    </p>
                </section>
            </aside>
        </div>
    </div>
</template>
