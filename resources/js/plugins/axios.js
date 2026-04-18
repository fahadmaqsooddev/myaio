import axios from 'axios';
import NProgress from '../config/nprogress';
import { useNotificationStore } from '../store/notification';
import { useAuthStore } from '../store/auth';

// Create axios instance
const axiosInstance = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
    },
    withCredentials: (import.meta.env.VITE_WITH_CREDENTIALS || 'false') === 'true'
});

// Initialize default Authorization header from localStorage on boot
const bootToken = localStorage.getItem('token');
if (bootToken) {
    axiosInstance.defaults.headers.common['Authorization'] = `Bearer ${bootToken}`;
}

// Request interceptor
axiosInstance.interceptors.request.use(
    (config) => {
        // Start progress bar
        NProgress.start();
        
        // Add auth token if exists (prefer latest from store/localStorage)
        const token = localStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        } else {
            // If no token in localStorage but we're making a request to a protected route
            // This might indicate the token was deleted manually or a storage timing issue
            const authStore = useAuthStore();
            if (authStore.token) {
                console.log('Token missing from localStorage but exists in store, attempting to restore...');
                // Try restoring rather than clearing immediately in production
                localStorage.setItem('token', authStore.token);
                if (authStore.user) localStorage.setItem('user', JSON.stringify(authStore.user));
                if (authStore.roles?.length) localStorage.setItem('roles', JSON.stringify(authStore.roles));
                if (authStore.permissions?.length) localStorage.setItem('permissions', JSON.stringify(authStore.permissions));
                if (authStore.tokenExpiration) localStorage.setItem('tokenExpiration', authStore.tokenExpiration.toString());
                config.headers.Authorization = `Bearer ${authStore.token}`;
            }
        }
        
        return config;
    },
    (error) => {
        NProgress.done();
        const notificationStore = useNotificationStore();
        notificationStore.error('Request failed to send');
        return Promise.reject(error);
    }
);

// Response interceptor
axiosInstance.interceptors.response.use(
    (response) => {
        // Complete progress bar
        NProgress.done();
        
        // Don't show any automatic notifications - let components handle their own
        return response;
    },
    (error) => {
        // Complete progress bar on error
        NProgress.done();
        
        const notificationStore = useNotificationStore();
        
        // Handle different error scenarios
        if (error.response) {
            // Server responded with error
            const messageRaw = error.response.data?.message || '';
            const message = String(messageRaw).toLowerCase();
            
            if (error.response.status === 401) {
                // Only logout for actual expiration/invalid cases
                const isLogoutRequest = error.config?.url?.includes('/logout');
                const isTokenValidationRequest = error.config?.url?.includes('/validate-token');
                
                if (!isLogoutRequest && !isTokenValidationRequest) {
                    // Avoid forcing logout on 'token not provided' to prevent proxy/header issues causing loops in prod
                    const isExpired = message.includes('expired');
                    const isInvalid = message.includes('invalid');
                    if (isExpired || isInvalid) {
                        const authStore = useAuthStore();
                        authStore.forceLogout(true);
                    } else {
                        // Preserve state; let caller decide (often a proxy dropped the Authorization header)
                        console.warn('401 received without explicit expired/invalid message; preserving auth state');
                    }
                }
            } else if (error.response.status === 422) {
                // Validation errors: let components handle
            }
            // Other errors: let components handle
        } else if (error.request) {
            // Request made but no response
            notificationStore.error('No response from server. Please check your connection.');
        } else {
            // Something else went wrong
            notificationStore.error('An unexpected error occurred.');
        }
        
        return Promise.reject(error);
    }
);

export default axiosInstance; 