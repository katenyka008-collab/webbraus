<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';
import { send } from '@/routes/verification';

defineOptions({
    layout: {
        title: 'Підтвердження пошти',
        description:
            'Будь ласка, підтвердьте електронну пошту, перейшовши за посиланням із листа.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Підтвердження пошти" />

    <div
        v-if="status === 'verification-link-sent'"
        class="mb-4 rounded-lg bg-emerald-500/10 p-3 text-center text-sm font-medium text-emerald-600 dark:text-emerald-400"
    >
        Нове посилання для підтвердження надіслано на вашу електронну пошту.
    </div>

    <Form
        v-bind="send.form()"
        class="space-y-6 text-center"
        v-slot="{ processing }"
    >
        <Button
            :disabled="processing"
            variant="secondary"
            class="w-full sm:w-auto"
        >
            <Spinner v-if="processing" />
            Надіслати лист повторно
        </Button>

        <TextLink :href="logout()" as="button" class="mx-auto block text-sm">
            Вийти з акаунта
        </TextLink>
    </Form>
</template>
