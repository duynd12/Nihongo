<script setup lang="ts">
import { ArrowDown, ArrowUp, Plus, Trash2, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import JaInput from '@/components/admin/JaInput.vue';
import {
    childNode,
    emptyValue,
    isJapanese,
    kindOf,
    labelFor,
    resolve,
} from '@/diagrams/schemaForm';
import type { SchemaNode } from '@/diagrams/schemaForm';

defineOptions({ name: 'SchemaField' });

/**
 * One field of a diagram definition, drawn from its JSON Schema. Objects and arrays
 * render their children with this same component, so every diagram type gets a form
 * without type-specific code.
 */
const props = withDefaults(
    defineProps<{
        node: SchemaNode;
        /** JSON pointer of this value, matching validator error paths ("/actor/ja"). */
        path: string;
        name: string;
        required?: boolean;
        errors: Record<string, string[]>;
        enumLabels?: Record<string, string>;
        depth?: number;
    }>(),
    { required: false, enumLabels: () => ({}), depth: 0 },
);

const model = defineModel<unknown>({ required: true });

const resolved = computed(() => resolve(props.node));
const kind = computed(() => kindOf(resolved.value));
const schema = computed(() => resolved.value.schema);
const label = computed(() => labelFor(props.name));
const fieldId = computed(
    () => `sf${props.path.replaceAll('/', '-') || '-root'}`,
);
const ownErrors = computed(() => props.errors[props.path] ?? []);

// Object helpers ---------------------------------------------------------------
const objectValue = computed(
    () => (model.value ?? {}) as Record<string, unknown>,
);

function setProp(key: string, value: unknown): void {
    model.value = { ...objectValue.value, [key]: value };
}

function removeProp(key: string): void {
    const next = { ...objectValue.value };
    delete next[key];
    model.value = next;
}

function propNode(key: string): SchemaNode {
    return childNode(resolved.value, schema.value.properties?.[key] ?? {});
}

const isRequired = (key: string) => (schema.value.required ?? []).includes(key);

// Array helpers ----------------------------------------------------------------
const arrayValue = computed(() =>
    Array.isArray(model.value) ? (model.value as unknown[]) : [],
);
const itemNode = computed(() =>
    childNode(resolved.value, schema.value.items ?? {}),
);

function setItem(index: number, value: unknown): void {
    const next = [...arrayValue.value];
    next[index] = value;
    model.value = next;
}

function addItem(): void {
    model.value = [...arrayValue.value, emptyValue(itemNode.value)];
}

function removeItem(index: number): void {
    model.value = arrayValue.value.filter((_, i) => i !== index);
}

function moveItem(index: number, offset: -1 | 1): void {
    const next = [...arrayValue.value];
    [next[index], next[index + offset]] = [next[index + offset], next[index]];
    model.value = next;
}

// Map helpers (e.g. comparison cells keyed by item id) ------------------------------
const valueNode = computed(() =>
    childNode(
        resolved.value,
        typeof schema.value.additionalProperties === 'object'
            ? schema.value.additionalProperties
            : {},
    ),
);
const newKey = ref('');

function addEntry(): void {
    const key = newKey.value.trim();
    if (key !== '' && !(key in objectValue.value)) {
        setProp(key, emptyValue(valueNode.value));
        newKey.value = '';
    }
}

const nested = computed(() => props.depth > 0);
</script>

<template>
    <!-- Object: a group of named fields -->
    <fieldset
        v-if="kind === 'object'"
        :class="[
            'grid gap-3',
            nested ? 'rounded-xl border bg-background/60 p-3' : '',
        ]"
    >
        <legend v-if="nested" class="px-1 text-sm font-bold">
            {{ label }}
        </legend>
        <p
            v-for="message in ownErrors"
            :key="message"
            class="text-sm font-medium text-destructive"
        >
            {{ message }}
        </p>
        <template v-for="(_, key) in schema.properties" :key="key">
            <div v-if="objectValue[key] !== undefined" class="relative">
                <SchemaField
                    :model-value="objectValue[key]"
                    :node="propNode(String(key))"
                    :path="`${path}/${key}`"
                    :name="String(key)"
                    :required="isRequired(String(key))"
                    :errors="errors"
                    :enum-labels="enumLabels"
                    :depth="depth + 1"
                    @update:model-value="setProp(String(key), $event)"
                />
                <button
                    v-if="!isRequired(String(key))"
                    type="button"
                    class="absolute top-0 right-0 rounded-md p-1 text-muted-foreground hover:bg-destructive/10 hover:text-destructive"
                    :aria-label="`Bỏ trường ${labelFor(String(key))}`"
                    @click="removeProp(String(key))"
                >
                    <X class="size-4" />
                </button>
            </div>
        </template>
        <div class="flex flex-wrap gap-2">
            <template v-for="(_, key) in schema.properties" :key="key">
                <button
                    v-if="objectValue[key] === undefined"
                    type="button"
                    class="inline-flex items-center gap-1 rounded-md border border-dashed px-2 py-1 text-xs font-semibold text-primary hover:bg-secondary"
                    @click="
                        setProp(String(key), emptyValue(propNode(String(key))))
                    "
                >
                    <Plus class="size-3" aria-hidden="true" />
                    {{ labelFor(String(key)) }}
                </button>
            </template>
        </div>
    </fieldset>

    <!-- Array: an ordered list -->
    <fieldset v-else-if="kind === 'array'" class="grid gap-2">
        <legend class="mb-1 text-sm font-bold">
            {{ label }}
            <span class="font-normal text-muted-foreground"
                >({{ arrayValue.length
                }}<template v-if="schema.maxItems">
                    / tối đa {{ schema.maxItems }}</template
                >)</span
            >
        </legend>
        <p
            v-for="message in ownErrors"
            :key="message"
            class="text-sm font-medium text-destructive"
        >
            {{ message }}
        </p>
        <ol class="grid gap-2">
            <li
                v-for="(item, index) in arrayValue"
                :key="index"
                class="grid grid-cols-[auto_minmax(0,1fr)_auto] items-start gap-2"
            >
                <span
                    class="mt-2 grid size-6 place-items-center rounded-md bg-secondary text-xs font-bold text-secondary-foreground"
                    >{{ index + 1 }}</span
                >
                <SchemaField
                    :model-value="item"
                    :node="itemNode"
                    :path="`${path}/${index}`"
                    :name="`Mục ${index + 1}`"
                    :errors="errors"
                    :enum-labels="enumLabels"
                    :depth="depth + 1"
                    @update:model-value="setItem(index, $event)"
                />
                <div class="mt-1 flex flex-col">
                    <button
                        type="button"
                        class="rounded p-1 hover:bg-accent disabled:opacity-30"
                        :disabled="index === 0"
                        :aria-label="`Đưa mục ${index + 1} lên`"
                        @click="moveItem(index, -1)"
                    >
                        <ArrowUp class="size-3.5" />
                    </button>
                    <button
                        type="button"
                        class="rounded p-1 hover:bg-accent disabled:opacity-30"
                        :disabled="index === arrayValue.length - 1"
                        :aria-label="`Đưa mục ${index + 1} xuống`"
                        @click="moveItem(index, 1)"
                    >
                        <ArrowDown class="size-3.5" />
                    </button>
                    <button
                        type="button"
                        class="rounded p-1 text-destructive hover:bg-destructive/10 disabled:opacity-30"
                        :disabled="arrayValue.length <= (schema.minItems ?? 0)"
                        :aria-label="`Xoá mục ${index + 1}`"
                        @click="removeItem(index)"
                    >
                        <Trash2 class="size-3.5" />
                    </button>
                </div>
            </li>
        </ol>
        <button
            v-if="
                schema.maxItems === undefined ||
                arrayValue.length < schema.maxItems
            "
            type="button"
            class="inline-flex w-fit items-center gap-1 rounded-md border border-dashed border-primary/50 px-2.5 py-1 text-xs font-semibold text-primary hover:bg-secondary"
            @click="addItem"
        >
            <Plus class="size-3.5" aria-hidden="true" /> Thêm vào "{{ label }}"
        </button>
    </fieldset>

    <!-- Map: free keys (ids) with one value each -->
    <fieldset
        v-else-if="kind === 'map'"
        class="grid gap-2 rounded-xl border bg-background/60 p-3"
    >
        <legend class="px-1 text-sm font-bold">{{ label }}</legend>
        <p
            v-for="message in ownErrors"
            :key="message"
            class="text-sm font-medium text-destructive"
        >
            {{ message }}
        </p>
        <div
            v-for="(value, key) in objectValue"
            :key="key"
            class="grid grid-cols-[8rem_minmax(0,1fr)_auto] items-start gap-2"
        >
            <code class="mt-2 truncate text-xs font-bold">{{ key }}</code>
            <SchemaField
                :model-value="value"
                :node="valueNode"
                :path="`${path}/${key}`"
                :name="String(key)"
                :errors="errors"
                :enum-labels="enumLabels"
                :depth="depth + 1"
                @update:model-value="setProp(String(key), $event)"
            />
            <button
                type="button"
                class="mt-1 rounded p-1 text-destructive hover:bg-destructive/10"
                :aria-label="`Xoá ${key}`"
                @click="removeProp(String(key))"
            >
                <Trash2 class="size-3.5" />
            </button>
        </div>
        <div class="flex gap-2">
            <label :for="`${fieldId}-new`" class="sr-only">Id mới</label>
            <input
                :id="`${fieldId}-new`"
                v-model="newKey"
                class="field-control w-40 font-mono text-xs"
                placeholder="id, ví dụ: ageru"
                @keydown.enter.prevent="addEntry"
            />
            <button
                type="button"
                class="rounded-md border border-dashed border-primary/50 px-2.5 text-xs font-semibold text-primary"
                @click="addEntry"
            >
                Thêm
            </button>
        </div>
    </fieldset>

    <!-- Leaf values -->
    <div v-else class="grid gap-1">
        <label
            v-if="kind !== 'boolean'"
            :for="fieldId"
            class="text-xs font-semibold text-muted-foreground"
        >
            {{ label }}
            <span v-if="required" class="text-destructive" aria-hidden="true"
                >*</span
            >
        </label>

        <select
            v-if="kind === 'enum'"
            :id="fieldId"
            :value="model"
            class="field-control"
            @change="model = ($event.target as HTMLSelectElement).value"
        >
            <option v-for="option in schema.enum" :key="option" :value="option">
                {{ enumLabels[option] ?? option }}
            </option>
        </select>

        <label
            v-else-if="kind === 'boolean'"
            class="flex items-center gap-2 text-sm font-semibold"
        >
            <input
                :id="fieldId"
                v-model="model"
                type="checkbox"
                class="size-4 accent-primary"
            />
            {{ label }}
        </label>

        <JaInput
            v-else-if="isJapanese(name, resolved)"
            :id="fieldId"
            :model-value="(model as string | null) ?? ''"
            :invalid="ownErrors.length > 0"
            :maxlength="schema.maxLength ?? 500"
            @update:model-value="model = $event"
        />

        <textarea
            v-else-if="(schema.maxLength ?? 0) > 200"
            :id="fieldId"
            :value="(model as string | null) ?? ''"
            rows="2"
            class="field-control"
            :maxlength="schema.maxLength"
            :aria-invalid="ownErrors.length > 0"
            @input="model = ($event.target as HTMLTextAreaElement).value"
        />

        <input
            v-else
            :id="fieldId"
            :value="(model as string | null) ?? ''"
            :class="[
                'field-control',
                schema.pattern ? 'font-mono text-xs' : '',
            ]"
            :maxlength="schema.maxLength"
            :aria-invalid="ownErrors.length > 0"
            @input="model = ($event.target as HTMLInputElement).value"
        />

        <p
            v-for="message in ownErrors"
            :key="message"
            class="text-xs font-medium text-destructive"
        >
            {{ message }}
        </p>
    </div>
</template>
