<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Створення акаунта',
        description: 'Заповніть дані нижче, щоб зареєструватися',
    },
});
</script>

<template>
    <Head title="Реєстрація" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="name">Ім'я та прізвище</Label>
                <Input
                    id="name"
                    type="text"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="name"
                    name="name"
                    placeholder="Повне ім'я"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Електронна пошта</Label>
                <Input
                    id="email"
                    type="email"
                    required
                    :tabindex="2"
                    autocomplete="email"
                    name="email"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Пароль</Label>
                <PasswordInput
                    id="password"
                    required
                    :tabindex="3"
                    autocomplete="new-password"
                    name="password"
                    placeholder="Пароль"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">
                    Підтвердження пароля
                </Label>
                <PasswordInput
                    id="password_confirmation"
                    required
                    :tabindex="4"
                    autocomplete="new-password"
                    name="password_confirmation"
                    placeholder="Повторіть пароль"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <div class="grid gap-1.5">
                <label
                    for="terms"
                    class="flex items-start gap-3 text-sm text-muted-foreground"
                >
                    <input
                        id="terms"
                        type="checkbox"
                        name="terms"
                        value="1"
                        :tabindex="5"
                        class="mt-0.5 h-4 w-4 shrink-0 rounded border-border accent-indigo-500"
                    />
                    <span>
                        Я погоджуюся з
                        <a
                            href="#terms"
                            class="font-medium text-foreground underline underline-offset-4"
                        >
                            умовами використання
                        </a>
                        та політикою конфіденційності.
                    </span>
                </label>
                <InputError :message="errors.terms" />
            </div>

            <Button
                type="submit"
                class="mt-2 w-full"
                :tabindex="6"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                Створити акаунт
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Вже маєте акаунт?
            <TextLink
                :href="login()"
                class="underline underline-offset-4"
                :tabindex="7"
                >Увійти</TextLink
            >
        </div>

        <div
            id="terms"
            class="scroll-mt-6 rounded-xl border border-border p-4 text-xs leading-relaxed text-muted-foreground"
        >
            <p class="mb-2 font-medium text-foreground">Коротко про умови</p>
            <ul class="list-disc space-y-1 pl-5">
                <li>Вказуйте достовірні дані під час реєстрації.</li>
                <li>Не передавайте пароль третім особам і ввімкніть 2FA.</li>
                <li>Адміністратор може змінювати роль і видаляти акаунти.</li>
            </ul>
        </div>
    </Form>
</template>
