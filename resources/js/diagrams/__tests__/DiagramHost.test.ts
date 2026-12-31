import { mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it } from 'vite-plus/test';
import cases from '../../../../tests/fixtures/diagrams/cases.json';
import DiagramHost from '../components/DiagramHost.vue';
import type { DiagramPayload, DiagramType } from '../types';

type Case = { name: string; type: DiagramType; definition: unknown };

function payload(
    name: string,
    overrides: Partial<DiagramPayload> = {},
): DiagramPayload {
    const c = (cases as Case[]).find((x) => x.name === name)!;

    return {
        id: 1,
        type: c.type,
        type_label: 'Loại',
        title_vi: 'Sơ đồ {私|わたし}',
        caption_vi: null,
        definition: c.definition,
        ...overrides,
    } as DiagramPayload;
}

const stubs = { Link: { template: '<a><slot /></a>' } };

/** Pretend the screen is narrow (list view) or at least 768px wide (graph view). */
function setScreen(wide: boolean): void {
    window.matchMedia = ((query: string) => ({
        matches: wide,
        media: query,
        addEventListener: () => {},
        removeEventListener: () => {},
    })) as unknown as typeof window.matchMedia;
}

beforeEach(() => setScreen(false));

describe('DiagramHost', () => {
    it('renders the list view first, with every element as a button', () => {
        const wrapper = mount(DiagramHost, {
            props: {
                diagram: payload('action flow: valid'),
                roleLabels: { actor: 'Người thực hiện' },
            },
            global: { stubs },
        });

        expect(wrapper.get('figure').attributes('data-diagram-type')).toBe(
            'action_flow',
        );
        expect(wrapper.findAll('button[data-state]')).toHaveLength(4);
        expect(wrapper.text()).toContain('Người thực hiện');
        expect(wrapper.text()).toContain('Lợi ích');
        expect(wrapper.find('ruby').exists()).toBe(true);
    });

    it('explains an element when it is chosen, and hides it again on a second click', async () => {
        const wrapper = mount(DiagramHost, {
            props: { diagram: payload('action flow: valid') },
            global: { stubs },
        });
        const first = wrapper.get('button[data-state]');

        await first.trigger('click');
        expect(first.attributes('aria-pressed')).toBe('true');
        expect(wrapper.text()).toContain('Giải thích actor');
        expect(wrapper.text()).toContain('Trợ từ đi kèm');

        await first.trigger('click');
        expect(wrapper.text()).not.toContain('Giải thích actor');
    });

    it('dims elements that are not connected to the chosen one', async () => {
        const wrapper = mount(DiagramHost, {
            props: { diagram: payload('structure: valid') },
            global: { stubs },
        });
        const buttons = wrapper.findAll('button[data-state]');

        await buttons[1].trigger('click'); // は, linked to N1 only
        const states = wrapper
            .findAll('button[data-state]')
            .map((b) => b.attributes('data-state'));
        expect(states).toEqual(['related', 'selected', 'dimmed', 'dimmed']);
    });

    it('does not draw an invalid diagram', () => {
        const wrapper = mount(DiagramHost, {
            props: { diagram: payload('structure: link to unknown slot') },
            global: { stubs },
        });

        expect(wrapper.text()).toContain('Sơ đồ này đang được cập nhật');
        expect(wrapper.find('button').exists()).toBe(false);
    });

    it('shows a comparison as a table and links public grammar pages only', () => {
        const diagram = payload('comparison: valid');
        (
            diagram.definition as { items: { grammar_slug?: string }[] }
        ).items[0].grammar_slug = 'vte-agemasu';
        const wrapper = mount(DiagramHost, {
            props: {
                diagram,
                grammarUrls: { 'vte-agemasu': '/ngu-phap/vte-agemasu' },
            },
            global: {
                stubs: {
                    Link: {
                        props: ['href'],
                        template: '<a :href="href"><slot /></a>',
                    },
                },
            },
        });

        expect(wrapper.find('table').exists()).toBe(true);
        expect(
            wrapper.findAll('th[scope="row"]').map((th) => th.text()),
        ).toEqual(['Ai nhận?']);
        expect(wrapper.findAll('a').map((a) => a.attributes('href'))).toContain(
            '/ngu-phap/vte-agemasu',
        );
    });

    it('offers the graph view on wide screens, and lets the learner go back to the list', async () => {
        setScreen(true);
        const wrapper = mount(DiagramHost, {
            props: { diagram: payload('timeline: valid') },
            global: { stubs: { ...stubs, DiagramFlow: true } },
        });
        await wrapper.vm.$nextTick();

        const toggle = wrapper.get('[aria-label="Cách hiển thị"]');
        expect(
            toggle.findAll('button').map((b) => b.attributes('aria-pressed')),
        ).toEqual(['true', 'false']);
        expect(wrapper.text()).toContain('Đặt lại');

        await toggle.findAll('button')[1].trigger('click');
        expect(wrapper.findAll('button[data-state]')).toHaveLength(2);
    });

    it('never offers a graph for a comparison', async () => {
        setScreen(true);
        const wrapper = mount(DiagramHost, {
            props: { diagram: payload('comparison: valid') },
            global: { stubs },
        });
        await wrapper.vm.$nextTick();

        expect(wrapper.find('[aria-label="Cách hiển thị"]').exists()).toBe(
            false,
        );
    });

    it('renders furigana in the title', () => {
        const wrapper = mount(DiagramHost, {
            props: { diagram: payload('timeline: valid') },
            global: { stubs },
        });

        expect(wrapper.get('h3 ruby rt').text()).toBe('わたし');
    });
});
