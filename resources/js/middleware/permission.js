import { useAuthStore } from '../store/auth';

export function hasPermission(permission) {
    const authStore = useAuthStore();
    return authStore.hasPermission(permission);
}

export function hasAnyPermission(permissions) {
    const authStore = useAuthStore();
    return authStore.hasAnyPermission(permissions);
}

export function hasAllPermissions(permissions) {
    const authStore = useAuthStore();
    return authStore.hasAllPermissions(permissions);
}

export function hasRole(role) {
    const authStore = useAuthStore();
    return authStore.hasRole(role);
}

// Vue directive for permission checking
export const permission = {
    mounted(el, binding) {
        const authStore = useAuthStore();
        const { value } = binding;

        if (value) {
            const hasPermission = Array.isArray(value)
                ? authStore.hasAnyPermission(value)
                : authStore.hasPermission(value);

            if (!hasPermission) {
                el.parentNode?.removeChild(el);
            }
        }
    }
}; 