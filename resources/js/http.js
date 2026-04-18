import axios from 'axios';
import nprogress from 'nprogress';
import { useAuthStore } from './store/auth';
import { useNotificationStore } from './store/notification';

// Create axios instance
const http = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    },
    withCredentials: (import.meta.env.VITE_WITH_CREDENTIALS || 'false') === 'true'
});

// Set initial Authorization from localStorage
const bootToken = localStorage.getItem('token');
if (bootToken) {
    http.defaults.headers.common['Authorization'] = `Bearer ${bootToken}`;
}

// Request interceptor
http.interceptors.request.use(
    config => {
        nprogress.start();
        
        // Prefer latest token from localStorage/store
        const authStore = useAuthStore();
        const token = localStorage.getItem('token') || authStore.token;
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        
        return config;
    },
    error => {
        nprogress.done();
        return Promise.reject(error);
    }
);

// Response interceptor
http.interceptors.response.use(
    response => {
        nprogress.done();
        return response;
    },
    async error => {
        nprogress.done();
        const notificationStore = useNotificationStore();
        const authStore = useAuthStore();
        
        // Handle token expiration
        if (error.response?.status === 401) {
            try {
                // Inspect message to decide behavior
                const raw = error.response?.data?.message || '';
                const msg = String(raw).toLowerCase();
                const isExpired = msg.includes('expired');
                const isInvalid = msg.includes('invalid');
                const notProvided = msg.includes('token not provided');
                
                if (isExpired || isInvalid) {
                    // Try to refresh the token
                    await authStore.refreshToken();
                    // Retry the original request
                    const config = error.config;
                    config.headers.Authorization = `Bearer ${authStore.token}`;
                    return http(config);
                }
                
                // For generic 401s (often header stripped in prod), preserve auth and reject
                console.warn('401 without explicit expired/invalid; preserving auth state');
                return Promise.reject(error);
            } catch (refreshError) {
                // If refresh fails and it was explicitly expired/invalid, then logout
                console.warn('Refresh failed after 401, evaluating logout...');
                const raw = refreshError.response?.data?.message || '';
                const msg = String(raw).toLowerCase();
                const isExpired = msg.includes('expired');
                const isInvalid = msg.includes('invalid');
                if (isExpired || isInvalid) {
                    authStore.forceLogout(true);
                }
                return Promise.reject(error);
            }
        }

        // Handle validation errors
        if (error.response?.status === 422) {
            const errors = error.response.data.errors;
            const firstError = Object.values(errors)[0][0];
            notificationStore.error(firstError);
            return Promise.reject(error);
        }

        // Get debug mode from meta tag
        const isDebug = document.querySelector('meta[name="app-debug"]')?.content === 'true';

        // Handle server errors (500, 503, etc.)
        if (error.response?.status >= 500) {
            const errorMessage = isDebug 
                ? `Server Error: ${error.response?.data?.message || error.message}`
                : 'Server error occurred. Please try again later.';
            notificationStore.error(errorMessage);
            return Promise.reject(error);
        }

        // For other errors, just show notification and reject
        const errorMessage = error.response?.data?.error || error.response?.data?.message || 'Something went wrong';
        notificationStore.error(errorMessage);
        return Promise.reject(error);
    }
);

export default http; 