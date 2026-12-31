<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ImageIcon, Music } from '@lucide/vue';
import { ref } from 'vue';
import MediaUploadForm from '@/components/admin/MediaUploadForm.vue';
import Pagination from '@/components/admin/Pagination.vue';
import AudioButton from '@/components/japanese/AudioButton.vue';
import { formatDateTime } from '@/lib/datetime';
import { formatBytes } from '@/lib/media';
import type { MediaItem, MediaKind } from '@/lib/media';
import { index as mediaIndex } from '@/routes/admin/media';
import type { PageMeta } from '@/types/admin';

const props = defineProps<{
    assets: MediaItem[];
    meta: PageMeta;
    filters: { kind: string; q: string };
}>();

const kind = ref(props.filters.kind);
const q = ref(props.filters.q);
const uploadKind = ref<MediaKind>('image');

function filter(): void {
    router.get(
        mediaIndex().url,
        { kind: kind.value || undefined, q: q.value || undefined },
        { preserveState: true, replace: true },
    );
}

function uploaded(): void {
    router.reload({ only: ['assets', 'meta'] });
}
</script>

<template>
    <Head title="Thư viện media – CMS" />

    <div class="mx-auto grid w-full max-w-6xl gap-6 p-4 md:p-6">
        <header>
            <p class="text-sm font-semibold text-primary">Nội dung</p>
            <h1 class="text-2xl font-bold">Thư viện media</h1>
            <p class="text-sm text-muted-foreground">
                Ảnh và âm thanh dùng cho từ vựng và câu ví dụ. Chỉ tải lên tệp
                <b class="text-foreground">tự làm hoặc có giấy phép</b>, và ghi
                rõ nguồn.
            </p>
        </header>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <section class="grid gap-4">
                <form
                    class="flex flex-wrap gap-2 rounded-2xl border bg-card p-3 shadow-sm"
                    @submit.prevent="filter"
                >
                    <label for="m-kind" class="sr-only">Loại</label>
                    <select
                        id="m-kind"
                        v-model="kind"
                        class="field-control w-auto"
                    >
                        <option value="">Tất cả</option>
                        <option value="image">Ảnh</option>
                        <option value="audio">Âm thanh</option>
                    </select>
                    <label for="m-q" class="sr-only">Tìm</label>
                    <input
                        id="m-q"
                        v-model="q"
                        type="search"
                        class="field-control min-w-0 flex-1"
                        placeholder="Tìm theo mô tả hoặc nguồn…"
                    />
                    <button
                        type="submit"
                        class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground"
                    >
                        Lọc
                    </button>
                </form>

                <p
                    v-if="assets.length === 0"
                    class="rounded-2xl border bg-card p-8 text-center text-muted-foreground"
                >
                    Chưa có tệp nào.
                </p>
                <ul v-else class="grid grid-cols-2 gap-3 md:grid-cols-3">
                    <li
                        v-for="asset in assets"
                        :key="asset.id"
                        class="grid gap-2 rounded-2xl border bg-card p-3 text-sm shadow-sm"
                    >
                        <img
                            v-if="asset.kind === 'image'"
                            :src="asset.url"
                            :alt="asset.alt_vi ?? ''"
                            loading="lazy"
                            class="aspect-video w-full rounded-lg bg-muted object-contain"
                        />
                        <div
                            v-else
                            class="flex aspect-video items-center justify-center gap-3 rounded-lg bg-primary/5"
                        >
                            <Music
                                class="size-6 text-primary"
                                aria-hidden="true"
                            />
                            <AudioButton :src="asset.url" label="Nghe thử" />
                        </div>
                        <p class="flex items-center gap-1 font-bold">
                            <component
                                :is="asset.kind === 'image' ? ImageIcon : Music"
                                class="size-3.5 shrink-0 text-primary"
                                aria-hidden="true"
                            />
                            <span class="truncate">{{
                                asset.alt_vi || `#${asset.id}`
                            }}</span>
                        </p>
                        <p class="text-xs text-muted-foreground">
                            #{{ asset.id }} ·
                            {{ formatBytes(asset.size_bytes) }}
                            <template v-if="asset.width">
                                · {{ asset.width }}×{{ asset.height }}
                            </template>
                        </p>
                        <p class="text-xs text-muted-foreground">
                            Nguồn:
                            <b class="text-foreground">{{
                                asset.source ?? '—'
                            }}</b>
                            · {{ asset.license ?? 'chưa ghi giấy phép' }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ asset.uploader ?? '—' }} ·
                            {{ formatDateTime(asset.created_at) }}
                        </p>
                    </li>
                </ul>
                <Pagination :meta="meta" />
            </section>

            <aside class="grid gap-3 lg:sticky lg:top-4">
                <div
                    class="flex gap-1 rounded-lg bg-muted p-1 text-sm font-semibold"
                    role="group"
                    aria-label="Loại tệp tải lên"
                >
                    <button
                        v-for="k in ['image', 'audio'] as const"
                        :key="k"
                        type="button"
                        :aria-pressed="uploadKind === k"
                        class="flex-1 rounded-md px-3 py-1.5 aria-pressed:bg-card aria-pressed:text-primary aria-pressed:shadow-sm"
                        @click="uploadKind = k"
                    >
                        {{ k === 'image' ? 'Ảnh' : 'Âm thanh' }}
                    </button>
                </div>
                <MediaUploadForm
                    :key="uploadKind"
                    :kind="uploadKind"
                    id-prefix="library-upload"
                    @uploaded="uploaded"
                />
            </aside>
        </div>
    </div>
</template>
