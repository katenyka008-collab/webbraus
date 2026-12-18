<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ImagePlus, Save, Upload } from '@lucide/vue';
import { computed, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import type { Category } from '@/types';

type AdminItemPayload = {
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

const props = defineProps<{
    categories: Category[];
    item?: AdminItemPayload;
    old?: Record<string, unknown>;
    mode: 'create' | 'edit';
}>();

const oldValue = (key: string, fallback: string | number): string => {
    const value = props.old?.[key];

    if (typeof value === 'string' || typeof value === 'number') {
        return String(value);
    }

    return String(fallback);
};

const form = useForm({
    title: oldValue('title', props.item?.title ?? ''),
    description: oldValue('description', props.item?.description ?? ''),
    category_id: oldValue(
        'category_id',
        props.item?.category_id ?? props.categories[0]?.id ?? '',
    ),
    starts_at: oldValue('starts_at', props.item?.starts_at ?? ''),
    ends_at: oldValue('ends_at', props.item?.ends_at ?? ''),
    capacity: oldValue('capacity', props.item?.capacity ?? 10),
    status: oldValue('status', props.item?.status ?? 'published'),
    image: null as File | null,
});

const imageInput = ref<HTMLInputElement | null>(null);
const selectedImageName = ref('');
const selectedImagePreview = ref<string | null>(null);

const title = computed(() =>
    props.mode === 'create' ? 'Новий об’єкт каталогу' : 'Редагування об’єкта',
);

const onImageChange = (event: Event): void => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;

    form.image = file;
    selectedImageName.value = file?.name ?? '';

    if (selectedImagePreview.value) {
        URL.revokeObjectURL(selectedImagePreview.value);
    }

    selectedImagePreview.value = file ? URL.createObjectURL(file) : null;
};

const clearSelectedImage = (): void => {
    form.image = null;
    selectedImageName.value = '';

    if (selectedImagePreview.value) {
        URL.revokeObjectURL(selectedImagePreview.value);
        selectedImagePreview.value = null;
    }

    if (imageInput.value) {
        imageInput.value.value = '';
    }
};

const submit = (): void => {
    if (props.mode === 'create') {
        form.post('/admin/items', { forceFormData: true });

        return;
    }

    if (props.item) {
        form.put(`/admin/items/${props.item.id}`, {
            forceFormData: true,
        });
    }
};
</script>

<template>
    <form
        class="grid gap-6 lg:grid-cols-3"
        enctype="multipart/form-data"
        @submit.prevent="submit"
    >
        <!-- Main fields -->
        <div class="space-y-6 lg:col-span-2">
            <section
                class="rounded-2xl border border-border bg-card p-6 shadow-sm"
            >
                <h2 class="font-semibold">Основна інформація</h2>
                <p class="mt-1 text-xs text-muted-foreground">
                    Назва та опис відображаються в каталозі й на сторінці події.
                </p>

                <div class="mt-5 grid gap-5">
                    <div class="grid gap-1.5">
                        <label
                            for="title"
                            class="text-sm font-medium"
                        >
                            Назва
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            required
                            maxlength="150"
                            placeholder="Наприклад, Тестування сайтів у Chrome DevTools"
                            class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none placeholder:text-muted-foreground focus:border-indigo-500/60"
                        />
                        <InputError :message="form.errors.title" />
                    </div>

                    <div class="grid gap-1.5">
                        <label
                            for="description"
                            class="text-sm font-medium"
                        >
                            Опис
                        </label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="6"
                            required
                            minlength="20"
                            maxlength="5000"
                            placeholder="Детально опишіть подію, програму та що отримають учасники..."
                            class="w-full rounded-xl border border-border bg-background px-3 py-2.5 text-sm leading-relaxed outline-none placeholder:text-muted-foreground focus:border-indigo-500/60"
                        />
                        <p class="text-xs text-muted-foreground">
                            Щонайменше 20 символів.
                        </p>
                        <InputError :message="form.errors.description" />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="grid gap-1.5">
                            <label
                                for="category_id"
                                class="text-sm font-medium"
                            >
                                Категорія
                            </label>
                            <select
                                id="category_id"
                                v-model="form.category_id"
                                required
                                class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-indigo-500/60"
                            >
                                <option
                                    v-for="category in categories"
                                    :key="category.id"
                                    :value="String(category.id)"
                                >
                                    {{ category.name }}
                                </option>
                            </select>
                            <InputError :message="form.errors.category_id" />
                        </div>

                        <div class="grid gap-1.5">
                            <label
                                for="capacity"
                                class="text-sm font-medium"
                            >
                                Кількість місць
                            </label>
                            <input
                                id="capacity"
                                v-model="form.capacity"
                                type="number"
                                required
                                min="1"
                                max="10000"
                                class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-indigo-500/60"
                            />
                            <InputError :message="form.errors.capacity" />
                        </div>
                    </div>
                </div>
            </section>

            <section
                class="rounded-2xl border border-border bg-card p-6 shadow-sm"
            >
                <h2 class="font-semibold">Дата й час проведення</h2>
                <p class="mt-1 text-xs text-muted-foreground">
                    Для нових подій дата початку має бути в майбутньому.
                </p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div class="grid gap-1.5">
                        <label
                            for="starts_at"
                            class="text-sm font-medium"
                        >
                            Початок
                        </label>
                        <input
                            id="starts_at"
                            v-model="form.starts_at"
                            type="datetime-local"
                            required
                            class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-indigo-500/60"
                        />
                        <InputError :message="form.errors.starts_at" />
                    </div>

                    <div class="grid gap-1.5">
                        <label
                            for="ends_at"
                            class="text-sm font-medium"
                        >
                            Завершення
                        </label>
                        <input
                            id="ends_at"
                            v-model="form.ends_at"
                            type="datetime-local"
                            required
                            class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-indigo-500/60"
                        />
                        <InputError :message="form.errors.ends_at" />
                    </div>
                </div>
            </section>
        </div>

        <!-- Sidebar -->
        <aside class="space-y-6">
            <section
                class="rounded-2xl border border-border bg-card p-6 shadow-sm"
            >
                <h2 class="font-semibold">Публікація</h2>

                <div class="mt-4 grid gap-1.5">
                    <label for="status" class="text-sm font-medium">
                        Статус
                    </label>
                    <select
                        id="status"
                        v-model="form.status"
                        required
                        class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-indigo-500/60"
                    >
                        <option value="draft">Чернетка</option>
                        <option value="published">Опубліковано</option>
                        <option value="archived">Архів</option>
                    </select>
                    <p class="text-xs leading-relaxed text-muted-foreground">
                        Лише опубліковані об’єкти показуються в публічному
                        каталозі.
                    </p>
                    <InputError :message="form.errors.status" />
                </div>

                <div
                    v-if="item?.active_applications_count"
                    class="mt-4 rounded-xl border border-amber-500/30 bg-amber-500/5 p-3 text-xs leading-relaxed text-amber-700 dark:text-amber-400"
                >
                    У цього об’єкта {{ item.active_applications_count }} активних
                    заявок. Кількість місць не може бути меншою за це значення.
                </div>
            </section>

            <section
                class="rounded-2xl border border-border bg-card p-6 shadow-sm"
            >
                <h2 class="flex items-center gap-2 font-semibold">
                    <ImagePlus class="h-4 w-4 text-indigo-500" />
                    Зображення
                </h2>
                <p class="mt-1 text-xs leading-relaxed text-muted-foreground">
                    JPEG, PNG або WebP, не більше 2 МБ. Якщо завантажити нове
                    зображення під час редагування, попереднє буде замінено.
                </p>

                <div class="mt-4">
                    <div
                        v-if="selectedImagePreview || item?.image_url"
                        class="overflow-hidden rounded-xl border border-border bg-muted"
                    >
                        <img
                            :src="selectedImagePreview ?? item?.image_url ?? ''"
                            :alt="item?.title ?? 'Попередній перегляд'"
                            class="h-40 w-full object-cover"
                        />
                    </div>
                    <div
                        v-else
                        class="flex h-40 items-center justify-center rounded-xl border border-dashed border-border bg-muted/40 text-muted-foreground"
                    >
                        <ImagePlus class="h-8 w-8" />
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <label
                        for="image"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-border px-3.5 py-2 text-sm font-medium transition-colors hover:bg-muted"
                    >
                        <Upload class="h-4 w-4" />
                        Обрати файл
                    </label>
                    <input
                        id="image"
                        ref="imageInput"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="sr-only"
                        @change="onImageChange"
                    />
                    <button
                        v-if="selectedImageName"
                        type="button"
                        class="text-xs font-medium text-muted-foreground hover:text-red-600"
                        @click="clearSelectedImage"
                    >
                        Прибрати вибір
                    </button>
                </div>
                <p
                    v-if="selectedImageName"
                    class="mt-2 truncate text-xs text-muted-foreground"
                >
                    {{ selectedImageName }}
                </p>
                <InputError :message="form.errors.image" class="mt-2" />
            </section>

            <div class="flex flex-col gap-2 sm:flex-row lg:flex-col">
                <button
                    type="submit"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-indigo-500 disabled:opacity-50"
                    :disabled="form.processing"
                >
                    <Save class="h-4 w-4" />
                    {{
                        mode === 'create'
                            ? 'Створити об’єкт'
                            : 'Зберегти зміни'
                    }}
                </button>
                <Link
                    href="/admin/items"
                    class="inline-flex flex-1 items-center justify-center rounded-xl border border-border px-4 py-2.5 text-sm font-medium transition-colors hover:bg-muted"
                >
                    Скасувати
                </Link>
            </div>
        </aside>
    </form>
</template>
