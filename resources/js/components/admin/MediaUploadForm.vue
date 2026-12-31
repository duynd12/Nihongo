<script setup lang="ts">
import { Upload } from '@lucide/vue';
import { ref } from 'vue';
import { uploadMedia } from '@/lib/media';
import type { MediaItem, MediaKind } from '@/lib/media';

/** Upload one image or audio file with its description, source and licence. */
const props = defineProps<{ kind: MediaKind; idPrefix: string }>();
const emit = defineEmits<{ uploaded: [item: MediaItem] }>();

const file = ref<File | null>(null);
const alt = ref('');
const source = ref('');
const license = ref('');
const busy = ref(false);
const error = ref<string | null>(null);
const input = ref<HTMLInputElement | null>(null);

async function submit(): Promise<void> {
    if (!file.value) {
        error.value = 'Hãy chọn tệp.';

        return;
    }

    busy.value = true;
    error.value = null;
    try {
        const item = await uploadMedia({
            kind: props.kind,
            file: file.value,
            alt_vi: alt.value,
            source: source.value,
            license: license.value,
        });
        file.value = null;
        alt.value = '';
        if (input.value) {
            input.value.value = '';
        }
        emit('uploaded', item);
    } catch (e) {
        error.value = e instanceof Error ? e.message : 'Tải lên thất bại.';
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <div
        class="grid gap-3 rounded-xl border border-dashed border-primary/40 bg-primary/5 p-3"
    >
        <p class="text-sm font-bold">
            Tải {{ kind === 'image' ? 'ảnh' : 'âm thanh' }} mới
        </p>
        <input
            :id="`${idPrefix}-file`"
            ref="input"
            type="file"
            :accept="
                kind === 'image'
                    ? 'image/jpeg,image/png,image/webp,image/gif'
                    : 'audio/mpeg,audio/mp4,audio/x-m4a,audio/aac,audio/ogg'
            "
            class="text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-primary file:px-3 file:py-1.5 file:font-semibold file:text-primary-foreground"
            :aria-label="kind === 'image' ? 'Chọn ảnh' : 'Chọn tệp âm thanh'"
            @change="
                file = ($event.target as HTMLInputElement).files?.[0] ?? null
            "
        />
        <input
            v-model="alt"
            class="field-control"
            :placeholder="
                kind === 'image'
                    ? 'Mô tả ảnh (bắt buộc, cho người khiếm thị)'
                    : 'Mô tả (không bắt buộc)'
            "
            :aria-label="kind === 'image' ? 'Mô tả ảnh' : 'Mô tả'"
            maxlength="255"
        />
        <div class="grid gap-2 sm:grid-cols-2">
            <input
                v-model="source"
                class="field-control"
                placeholder="Nguồn (ví dụ: tự vẽ, tự thu âm)"
                aria-label="Nguồn"
                maxlength="255"
            />
            <input
                v-model="license"
                class="field-control"
                placeholder="Giấy phép (ví dụ: CC BY 4.0)"
                aria-label="Giấy phép"
                maxlength="255"
            />
        </div>
        <p class="text-xs text-muted-foreground">
            Chỉ dùng tệp
            <b class="text-foreground">tự làm hoặc được phép dùng</b>.
            {{
                kind === 'image'
                    ? 'Ảnh được chuyển sang WebP, tối đa 1600px, xoá thông tin EXIF.'
                    : 'MP3, M4A hoặc OGG, tối đa 5 MB.'
            }}
        </p>
        <p
            v-if="error"
            role="alert"
            class="text-sm font-semibold text-destructive"
        >
            {{ error }}
        </p>
        <button
            type="button"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-3 py-2 text-sm font-semibold text-primary-foreground disabled:opacity-50"
            :disabled="busy"
            @click="submit"
        >
            <Upload class="size-4" aria-hidden="true" />
            {{ busy ? 'Đang tải lên…' : 'Tải lên' }}
        </button>
    </div>
</template>
