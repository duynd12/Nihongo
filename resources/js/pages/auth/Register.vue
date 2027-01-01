<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import AuthDivider from '@/components/AuthDivider.vue';
import GoogleButton from '@/components/GoogleButton.vue';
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
    canUseGoogle: boolean;
}>();

defineOptions({
    layout: {
        title: 'Tạo tài khoản miễn phí',
        description: 'Lưu tiến độ học và lịch ôn tập của riêng bạn.',
    },
});
</script>

<template>
    <Head title="Đăng ký" />

    <template v-if="canUseGoogle">
        <GoogleButton label="Đăng ký bằng Google" />
        <AuthDivider class="my-6">hoặc dùng email</AuthDivider>
    </template>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="name">Họ và tên</Label>
                <Input
                    id="name"
                    type="text"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="name"
                    name="name"
                    class="h-11"
                    placeholder="Họ và tên"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email</Label>
                <Input
                    id="email"
                    type="email"
                    required
                    :tabindex="2"
                    autocomplete="email"
                    name="email"
                    class="h-11"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Mật khẩu</Label>
                <PasswordInput
                    id="password"
                    required
                    :tabindex="3"
                    autocomplete="new-password"
                    name="password"
                    class="h-11"
                    placeholder="Mật khẩu"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Nhập lại mật khẩu</Label>
                <PasswordInput
                    id="password_confirmation"
                    required
                    :tabindex="4"
                    autocomplete="new-password"
                    name="password_confirmation"
                    class="h-11"
                    placeholder="Nhập lại mật khẩu"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="h-11 w-full text-base font-bold"
                tabindex="5"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                Tạo tài khoản
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Đã có tài khoản?
            <TextLink
                :href="login()"
                class="underline underline-offset-4"
                :tabindex="6"
                >Đăng nhập</TextLink
            >
        </div>
    </Form>
</template>
