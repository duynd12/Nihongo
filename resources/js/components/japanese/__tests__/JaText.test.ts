import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vite-plus/test';
import JaText from '@/components/japanese/JaText.vue';
import { useFurigana } from '@/composables/useFurigana';

describe('JaText', () => {
    it('renders furigana as ruby and marks the text as Japanese', () => {
        const wrapper = mount(JaText, {
            props: { text: '{友達|ともだち}に{教|おし}えます' },
        });

        const ruby = wrapper.findAll('ruby');
        expect(ruby).toHaveLength(2);
        expect(ruby[0].find('rt').text()).toBe('ともだち');
        expect(wrapper.attributes('lang')).toBe('ja');
        expect(wrapper.text()).toContain('に');
    });

    it('never renders markup from content', () => {
        const wrapper = mount(JaText, {
            props: { text: '<img src=x onerror=alert(1)>{日本|<b>にほん</b>}' },
        });

        expect(wrapper.find('img').exists()).toBe(false);
        expect(wrapper.find('b').exists()).toBe(false);
        expect(wrapper.text()).toContain('<img src=x onerror=alert(1)>');
    });

    it('hides readings when the learner turns furigana off, keeping layout stable', async () => {
        const { visible, toggle } = useFurigana();
        const wrapper = mount(JaText, { props: { text: '{私|わたし}' } });

        expect(visible.value).toBe(true);
        toggle();
        await wrapper.vm.$nextTick();
        expect(wrapper.get('rt').classes()).toContain('invisible');

        toggle();
        await wrapper.vm.$nextTick();
        expect(wrapper.get('rt').classes()).not.toContain('invisible');
    });

    it('lets a caller force readings regardless of the global setting', () => {
        const wrapper = mount(JaText, {
            props: { text: '{私|わたし}', furigana: false },
        });

        expect(wrapper.get('rt').classes()).toContain('invisible');
    });
});
