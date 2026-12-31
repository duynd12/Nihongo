import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { Auth, Role } from '@/types';

/**
 * Role/permission checks for showing or hiding UI. These are hints only: the server
 * authorizes every privileged action, so never rely on them for security.
 */
export function usePermissions() {
    const page = usePage<{ auth: Partial<Auth> }>();

    const roles = computed<Role[]>(() => page.props.auth?.roles ?? []);
    const permissions = computed<string[]>(
        () => page.props.auth?.permissions ?? [],
    );

    const can = (permission: string): boolean =>
        permissions.value.includes(permission);

    const hasRole = (role: Role): boolean => roles.value.includes(role);

    return { roles, permissions, can, hasRole };
}
