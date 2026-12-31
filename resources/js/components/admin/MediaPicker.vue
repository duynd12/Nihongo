<script setup lang="ts">
import { ImageIcon, Music, Search, X } from '@lucide/vue';
import { onMounted, ref, watch } from 'vue';
import MediaUploadForm from '@/components/admin/MediaUploadForm.vue';
import AudioButton from '@/components/japanese/AudioButton.vue';
import { searchMedia } from '@/lib/media';
import type { MediaItem, MediaKind } from '@/lib/media';

/**
 * Picks one uploaded image or audio file (or uploads a new one) and stores
 * only its id in the form; the server checks the id and its kind again.
 */
const props = defineProps<{
    kind: MediaKind;
    idPrefix: string;
    label: string;
}>();
const model = defineModel<number | null>({ required: true });

const selected = ref<MediaItem | null>(null);
const open = ref(false);
const query = ref('');
const results = ref<MediaItem[]>([]);
const loading = ref(false);
const error = ref<string | null>(null);

async function load(): Promise<void> {
    loading.value = true;
    error.value = null;
    try {
        results.value = await searchMedia({ kind: props.kind, q: query.value });
    } catch (e) {
        error.value = e instanceof Error ? e.message : 'Lỗi';
    } finally {
        loading.value = false;
    }
}

async function loadSelected(): Promise<void> {
    if (!model.value) {
        selected.value = null;

        return;
    }
    if (selected.value?.id !== model.value) {
        const [item] = await searchMedia({
            kind: props.kind,
            id: model.value,
        }).catch(() => []);
        selected.value = item ?? null;
    }
}

function choose(item: MediaItem): void {
    selected.value = item;
    model.value = item.id;
    open.value = false;
}

function toggle(): void {
    open.value = !open.value;
    if (open.value && results.value.length === 0) {
        void load();
    }
}

let timer: ReturnType<typeof setTimeout> | undefined;
watch(query, () => {
    clearTimeout(timer);
    timer = setTimeout(load, 300);
});
watch(model, loadSelected);
onMounted(loadSelected);
</script>

<template>
    <div class="grid content-start gap-2 self-start">
        <span class="text-sm font-semibold">{{ label }}</span>
        <div
            class="flex flex-wrap items-center gap-2 rounded-lg border bg-card p-2"
        >
            <template v-if="selected">
                <img
                    v-if="selected.kind === 'image'"
                    :src="selected.url"
                    :alt="selected.alt_vi ?? ''"
                    class="size-12 rounded-md border object-cover"
                />
                <AudioButton v-else :src="selected.url" label="Nghe thử" />
                <span class="min-w-0 flex-1 truncate text-sm font-semibold">
                    {{ selected.alt_vi || `#${selected.id}` }}
                </span>
            </template>
            <span
                v-else-if="model"
                class="flex-1 text-sm text-muted-foreground"
            >
                #{{ model }}
            </span>
            <span v-else class="flex-1 text-sm text-muted-foreground"
                >Chưa có</span
            >
            <button
                type="button"
                class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1.5 text-xs font-semibold hover:border-primary hover:text-primary"
                :aria-expanded="open"
                :aria-controls="`${idPrefix}-panel`"
                @click="toggle"
            >
                <component
                    :is="kind === 'image' ? ImageIcon : Music"
                    class="size-3.5"
                />
                {{ model ? 'Đổi' : 'Chọn' }}
            </button>
            <button
                v-if="model"
                type="button"
                class="rounded p-1 text-destructive hover:bg-destructive/10"
                aria-label="Bỏ chọn"
                @click="model = null"
            >
                <X class="size-4" />
            </button>
        </div>

        <div
            v-if="open"
            :id="`${idPrefix}-panel`"
            class="grid gap-3 rounded-xl border bg-secondary/20 p-3"
        >
            <label class="relative">
                <span class="sr-only">Tìm trong thư viện</span>
                <Search
                    class="absolute top-1/2 left-2.5 size-4 -translate-y-1/2 text-muted-foreground"
                    aria-hidden="true"
                />
                <input
                    v-model="query"
                    type="search"
                    class="field-control pl-8"
                    placeholder="Tìm theo mô tả hoặc nguồn…"
                />
            </label>
            <p v-if="error" class="text-sm text-destructive">{{ error }}</p>
            <p v-else-if="loading" class="text-sm text-muted-foreground">
                Đang tải…
            </p>
            <p
                v-else-if="results.length === 0"
                class="text-sm text-muted-foreground"
            >
                Thư viện chưa có tệp phù hợp.
            </p>
            <ul
                v-else
                class="grid max-h-64 grid-cols-2 gap-2 overflow-y-auto sm:grid-cols-3"
            >
                <li v-for="item in results" :key="item.id">
                    <button
                        type="button"
                        class="grid w-full gap-1 rounded-lg border bg-card p-2 text-left text-xs hover:border-primary aria-pressed:border-primary aria-pressed:ring-2 aria-pressed:ring-primary/30"
                        :aria-pressed="item.id === model"
                        @click="choose(item)"
                    >
                        <img
                            v-if="item.kind === 'image'"
                            :src="item.url"
                            :alt="item.alt_vi ?? ''"
                            loading="lazy"
                            class="aspect-video w-full rounded object-cover"
                        />
                        <Music
                            v-else
                            class="size-6 text-primary"
                            aria-hidden="true"
                        />
                        <span class="truncate font-semibold">{{
                            item.alt_vi || `#${item.id}`
                        }}</span>
                    </button>
                </li>
            </ul>
            <MediaUploadForm
                :kind="kind"
                :id-prefix="`${idPrefix}-upload`"
                @uploaded="choose"
            />
        </div>
    </div>
</template>
