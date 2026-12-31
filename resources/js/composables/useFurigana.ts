import { ref } from 'vue';

/**
 * Whether readings (furigana) are shown above kanji. Always shown during SSR and on
 * first render; learners can hide them to test themselves. Only changed by user
 * actions in the browser, so the module-level state never differs between SSR requests.
 */
const visible = ref(true);

export function useFurigana() {
    const toggle = () => {
        visible.value = !visible.value;
    };

    return { visible, toggle };
}
