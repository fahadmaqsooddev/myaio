import { defineStore } from 'pinia';

export const useNotificationStore = defineStore('notification', {
    state: () => ({
        notifications: []
    }),
    
    actions: {
        show(message, type = 'info', timeout = 3000, options = {}) {
            const id = Date.now();
            console.log(`Creating notification: ${type} - ${message}`, {
                id,
                message,
                type,
                timeout,
                options,
                stack: new Error().stack
            });
            this.notifications.push({
                id,
                message,
                type,
                timeout,
                ...options
            });
            // Auto remove notification after timeout
            setTimeout(() => {
                this.remove(id);
            }, timeout);
        },

        remove(id) {
            this.notifications = this.notifications.filter(n => n.id !== id);
        },

        success(message, timeout = 3000, options = {}) {
            this.show(message, 'success', timeout, options);
        },

        error(message, timeout = 5000, options = {}) {
            this.show(message, 'error', timeout, options);
        },

        info(message, timeout = 3000, options = {}) {
            this.show(message, 'info', timeout, options);
        },

        warning(message, timeout = 4000, options = {}) {
            this.show(message, 'warning', timeout, options);
        }
    }
}); 