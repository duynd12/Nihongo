<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { Seo } from '@/types/content';

/**
 * Title, description, canonical and robots for a public page. Rendered server-side
 * by Inertia SSR and kept in sync on client navigation. JSON-LD is printed by the
 * root Blade template instead (see resources/views/app.blade.php).
 */
defineProps<{ seo: Seo }>();
</script>

<template>
    <Head>
        <title>{{ seo.title }}</title>
        <meta
            head-key="description"
            name="description"
            :content="seo.description"
        />
        <meta head-key="robots" name="robots" :content="seo.robots" />
        <link head-key="canonical" rel="canonical" :href="seo.canonical" />
        <meta head-key="og:type" property="og:type" content="website" />
        <meta head-key="og:title" property="og:title" :content="seo.title" />
        <meta
            head-key="og:description"
            property="og:description"
            :content="seo.description"
        />
        <meta head-key="og:url" property="og:url" :content="seo.canonical" />
        <meta head-key="og:locale" property="og:locale" content="vi_VN" />
    </Head>
</template>
