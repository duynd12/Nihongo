<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Languages,
    BookText,
    Columns2,
    PencilLine,
    ClipboardCheck,
    GraduationCap,
    PenLine,
    Shapes,
} from '@lucide/vue';
import RevisionList from '@/components/admin/RevisionList.vue';
import { usePermissions } from '@/composables/usePermissions';
import contentRoutes from '@/routes/admin/content';
import type {
    ContentStatus,
    ContentTypeKey,
    RevisionSummary,
} from '@/types/admin';

defineProps<{
    counts: {
        type: ContentTypeKey;
        label: string;
        counts: Record<ContentStatus, number>;
    }[];
    pending: RevisionSummary[];
    mine: RevisionSummary[];
}>();

const { can } = usePermissions();

const icons = {
    lesson: GraduationCap,
    grammar: Shapes,
    vocabulary: BookText,
    comparison: Columns2,
    exercise: PencilLine,
    kanji: Languages,
};
</script>

<template>
    <Head title="Tổng quan CMS" />

    <div class="mx-auto grid w-full max-w-6xl gap-6 p-4 md:p-6">
        <header>
            <p class="text-sm font-semibold text-primary">Nihongo Visual CMS</p>
            <h1 class="text-2xl font-bold">Tổng quan nội dung</h1>
        </header>

        <div class="grid gap-4 md:grid-cols-3">
            <Link
                v-for="item in counts"
                :key="item.type"
                :href="contentRoutes.index(item.type).url"
                class="group rounded-2xl border bg-card p-5 shadow-sm transition hover:border-primary hover:shadow-md"
            >
                <p
                    class="flex items-center gap-2 text-lg font-bold group-hover:text-primary"
                >
                    <component
                        :is="icons[item.type]"
                        class="size-5 text-primary"
                        aria-hidden="true"
                    />
                    {{ item.label }}
                </p>
                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="text-muted-foreground">Đã xuất bản</dt>
                        <dd class="text-2xl font-extrabold text-success">
                            {{ item.counts.published }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Chờ duyệt</dt>
                        <dd class="text-2xl font-extrabold text-highlight">
                            {{ item.counts.pending_review }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Bản nháp</dt>
                        <dd class="text-lg font-bold">
                            {{ item.counts.draft }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Lưu trữ</dt>
                        <dd class="text-lg font-bold">
                            {{ item.counts.archived }}
                        </dd>
                    </div>
                </dl>
            </Link>
        </div>

        <section
            v-if="can('content.publish')"
            aria-labelledby="pending-title"
            class="rounded-2xl border bg-card p-5 shadow-sm"
        >
            <h2
                id="pending-title"
                class="flex items-center gap-2 text-lg font-bold"
            >
                <ClipboardCheck
                    class="size-5 text-highlight"
                    aria-hidden="true"
                />
                Chờ bạn duyệt
                <span class="rounded-full bg-highlight-soft px-2 text-sm">{{
                    pending.length
                }}</span>
            </h2>
            <RevisionList
                :revisions="pending"
                empty="Không có bản nào đang chờ duyệt."
                class="mt-2"
            />
        </section>

        <section
            aria-labelledby="mine-title"
            class="rounded-2xl border bg-card p-5 shadow-sm"
        >
            <h2
                id="mine-title"
                class="flex items-center gap-2 text-lg font-bold"
            >
                <PenLine class="size-5 text-primary" aria-hidden="true" /> Bản
                nháp của bạn
            </h2>
            <RevisionList
                :revisions="mine"
                empty="Bạn chưa có bản nháp nào đang mở."
                class="mt-2"
            />
        </section>
    </div>
</template>
