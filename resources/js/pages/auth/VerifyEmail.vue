<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';
import { send } from '@/routes/verification';

defineOptions({
    layout: {
        title: 'Xác minh email',
        description:
            'Hãy bấm vào đường dẫn chúng tôi vừa gửi tới email của bạn để xác minh.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Xác minh email" />

    <div
        v-if="status === 'verification-link-sent'"
        class="mb-4 text-center text-sm font-medium text-green-600"
    >
        Một đường dẫn xác minh mới đã được gửi tới email bạn dùng khi đăng ký.
    </div>

    <Form
        v-bind="send.form()"
        class="space-y-6 text-center"
        v-slot="{ processing }"
    >
        <Button :disabled="processing" variant="secondary">
            <Spinner v-if="processing" />
            Gửi lại email xác minh
        </Button>

        <TextLink :href="logout()" as="button" class="mx-auto block text-sm">
            Đăng xuất
        </TextLink>
    </Form>
</template>
