<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import JaText from '@/components/japanese/JaText.vue';
import type { ComparisonDefinition } from '../types';

/**
 * COMPARISON diagrams are a table, not a graph: rows are what is compared, columns the
 * patterns. On small screens each pattern becomes its own card instead of a wide table.
 */
const props = defineProps<{
    definition: ComparisonDefinition;
    /** Grammar pages that are public, by slug; other columns are not linked. */
    grammarUrls?: Record<string, string>;
}>();

const urlFor = (slug?: string) =>
    slug ? props.grammarUrls?.[slug] : undefined;
</script>

<template>
    <div class="space-y-4">
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr>
                        <th scope="col" class="w-40 border-b p-2 text-left">
                            <span class="sr-only">Tiêu chí</span>
                        </th>
                        <th
                            v-for="item in definition.items"
                            :key="item.id"
                            scope="col"
                            class="border-b p-2 text-left align-bottom"
                        >
                            <Link
                                v-if="urlFor(item.grammar_slug)"
                                :href="urlFor(item.grammar_slug)!"
                                class="underline-offset-4 hover:underline"
                            >
                                <JaText :text="item.label_ja" class="text-lg" />
                            </Link>
                            <JaText
                                v-else
                                :text="item.label_ja"
                                class="text-lg"
                            />
                            <span
                                class="block font-normal text-muted-foreground"
                                >{{ item.label_vi }}</span
                            >
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="dimension in definition.dimensions"
                        :key="dimension.id"
                    >
                        <th
                            scope="row"
                            class="border-b p-2 text-left align-top font-medium"
                        >
                            <JaText :text="dimension.label_vi" lang="vi" />
                        </th>
                        <td
                            v-for="item in definition.items"
                            :key="item.id"
                            class="border-b p-2 align-top"
                        >
                            <JaText
                                :text="dimension.values[item.id] ?? ''"
                                lang="vi"
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="space-y-3 md:hidden">
            <section
                v-for="item in definition.items"
                :key="item.id"
                class="rounded-lg border p-3"
            >
                <h4 class="mb-2">
                    <Link
                        v-if="urlFor(item.grammar_slug)"
                        :href="urlFor(item.grammar_slug)!"
                        class="underline underline-offset-4"
                    >
                        <JaText :text="item.label_ja" class="text-lg" />
                    </Link>
                    <JaText v-else :text="item.label_ja" class="text-lg" />
                    <span class="ml-2 text-sm text-muted-foreground">{{
                        item.label_vi
                    }}</span>
                </h4>
                <dl class="space-y-1 text-sm">
                    <div
                        v-for="dimension in definition.dimensions"
                        :key="dimension.id"
                    >
                        <dt class="font-medium text-muted-foreground">
                            <JaText :text="dimension.label_vi" lang="vi" />
                        </dt>
                        <JaText
                            :text="dimension.values[item.id] ?? ''"
                            as="dd"
                            lang="vi"
                        />
                    </div>
                </dl>
            </section>
        </div>

        <div v-if="definition.examples?.length" class="space-y-2">
            <h4 class="text-sm font-semibold">Ví dụ</h4>
            <ul class="space-y-2">
                <li
                    v-for="(example, i) in definition.examples"
                    :key="i"
                    class="rounded-lg bg-muted/40 p-3"
                >
                    <span class="text-xs font-medium text-muted-foreground">
                        <JaText
                            :text="
                                definition.items.find(
                                    (it) => it.id === example.item,
                                )?.label_ja ?? ''
                            "
                        />
                    </span>
                    <JaText
                        :text="example.ja"
                        as="p"
                        class="text-base leading-loose"
                    />
                    <p
                        v-if="example.romaji"
                        class="text-sm text-muted-foreground italic"
                    >
                        {{ example.romaji }}
                    </p>
                    <JaText
                        :text="example.vi"
                        as="p"
                        lang="vi"
                        class="text-sm"
                    />
                </li>
            </ul>
        </div>
    </div>
</template>
