import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vite-plus/test';
import Heading from '@/components/Heading.vue';

// Smoke test for the component-test toolchain (SFC compile + jsdom + test-utils).
describe('Heading', () => {
    it('renders Vietnamese and Japanese text with an optional description', () => {
        const wrapper = mount(Heading, {
            props: {
                title: 'Ngữ pháp Vてあげます',
                description: '〜てあげます',
            },
        });

        expect(wrapper.get('h2').text()).toBe('Ngữ pháp Vてあげます');
        expect(wrapper.get('p').text()).toBe('〜てあげます');
    });

    it('omits the description when none is given', () => {
        const wrapper = mount(Heading, { props: { title: 'Bài 24' } });

        expect(wrapper.find('p').exists()).toBe(false);
    });
});
