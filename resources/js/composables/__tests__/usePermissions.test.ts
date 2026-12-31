import { describe, expect, it, vi } from 'vite-plus/test';
import { reactive } from 'vue';
import { usePermissions } from '@/composables/usePermissions';

const page = reactive<{ props: Record<string, unknown> }>({ props: {} });

vi.mock('@inertiajs/vue3', () => ({ usePage: () => page }));

describe('usePermissions', () => {
    it('denies everything for guests', () => {
        page.props = { auth: { user: null, roles: [], permissions: [] } };
        const { can, hasRole } = usePermissions();

        expect(can('cms.access')).toBe(false);
        expect(hasRole('student')).toBe(false);
    });

    it('tolerates pages without shared auth props', () => {
        page.props = {};
        const { can, roles } = usePermissions();

        expect(can('cms.access')).toBe(false);
        expect(roles.value).toEqual([]);
    });

    it('reflects the permissions shared by the server and reacts to changes', () => {
        page.props = {
            auth: {
                user: { id: 1 },
                roles: ['editor'],
                permissions: ['cms.access', 'content.create'],
            },
        };
        const { can, hasRole } = usePermissions();

        expect(hasRole('editor')).toBe(true);
        expect(hasRole('admin')).toBe(false);
        expect(can('content.create')).toBe(true);
        expect(can('content.publish')).toBe(false);

        page.props = {
            auth: {
                user: { id: 1 },
                roles: ['admin'],
                permissions: ['content.publish'],
            },
        };

        expect(can('content.publish')).toBe(true);
    });
});
