import axios from 'axios';
import { useAuthStore } from '../store/auth';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';

// Configure NProgress
NProgress.configure({
    showSpinner: false,
    minimum: 0.1,
    easing: 'ease',
    speed: 500,
});

let requestsInProgress = 0;

export function setupHttpInterceptors() {
    // Request interceptor
    axios.interceptors.request.use(
        config => {
            requestsInProgress++;
            NProgress.start();
            const authStore = useAuthStore();
            if (authStore.token) {
                config.headers.Authorization = `Bearer ${authStore.token}`;
            }
            return config;
        },
        error => {
            requestsInProgress--;
            if (requestsInProgress === 0) {
                NProgress.done();
            }
            return Promise.reject(error);
        }
    );

    // Response interceptor
    axios.interceptors.response.use(
        response => {
            requestsInProgress--;
            if (requestsInProgress === 0) {
                NProgress.done();
            }
            return response;
        },
        async error => {
            requestsInProgress--;
            if (requestsInProgress === 0) {
                NProgress.done();
            }
            const authStore = useAuthStore();

            if (error.response) {
                // Handle 401 Unauthorized
                if (error.response.status === 401) {
                    const raw = error.response?.data?.message || '';
                    const msg = String(raw).toLowerCase();
                    const isExpired = msg.includes('expired');
                    const isInvalid = msg.includes('invalid');

                    // Try refresh only when explicitly expired/invalid
                    if (isExpired || isInvalid) {
                        try {
                            await authStore.refreshToken();
                            // Retry the original request
                            const config = error.config;
                            config.headers.Authorization = `Bearer ${authStore.token}`;
                            return axios(config);
                        } catch (refreshError) {
                            // If refresh fails, then logout
                            authStore.forceLogout(true);
                        }
                    }
                    // Otherwise, preserve state and let caller handle
                }
            }

            return Promise.reject(error);
        }
    );
} 
export default axios