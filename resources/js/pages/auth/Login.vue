<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import AuthDivider from '@/components/AuthDivider.vue';
import GoogleButton from '@/components/GoogleButton.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import PasskeyVerify from '@/components/PasskeyVerify.vue';

defineOptions({
    layout: {
        title: 'Đăng nhập',
        description: 'Chào mừng bạn quay lại. Đăng nhập để học tiếp.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
    canUseGoogle: boolean;
}>();
</script>

<template>
    <Head title="Đăng nhập" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-success"
    >
        {{ status }}
    </div>

    <div class="grid gap-3">
        <GoogleButton v-if="canUseGoogle" label="Đăng nhập bằng Google" />
        <PasskeyVerify hide-separator />
    </div>
    <AuthDivider class="my-6">hoặc dùng email</AuthDivider>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="email">Email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    class="h-11"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label for="password">Mật khẩu</Label>
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-sm"
                        :tabindex="5"
                    >
                        Quên mật khẩu?
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    class="h-11"
                    placeholder="Mật khẩu"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <Label for="remember" class="flex items-center space-x-3">
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>Ghi nhớ đăng nhập</span>
                </Label>
            </div>

            <Button
                type="submit"
                class="h-11 w-full text-base font-bold"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                Đăng nhập
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Chưa có tài khoản?
            <TextLink :href="register()" :tabindex="5">Đăng ký</TextLink>
        </div>
    </Form>
</template>
