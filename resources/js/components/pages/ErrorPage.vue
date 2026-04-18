<template>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="error-page">
                    <h1 class="error-code">{{ errorCode }}</h1>
                    <h2 class="error-title mb-4">{{ errorTitle }}</h2>
                    <p class="error-message mb-4">{{ message || 'We apologize for the inconvenience. Please try again later.' }}</p>
                    <div class="error-actions">
                        <button @click="goBack" class="btn btn-primary me-2">Go Back</button>
                        <button @click="goHome" class="btn btn-outline-primary">Go to Home</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ErrorPage',
    props: {
        message: {
            type: String,
            default: ''
        }
    },
    computed: {
        errorCode() {
            const status = this.$route.query.status;
            if (status === '404') return '404';
            if (status === '401') return '401';
            if (status === '403') return '403';
            if (status === '500') return '500';
            return 'Oops!';
        },
        errorTitle() {
            const status = this.$route.query.status;
            if (status === '404') return 'Page Not Found';
            if (status === '401') return 'Unauthorized';
            if (status === '403') return 'Access Denied';
            if (status === '500') return 'Server Error';
            return 'Something went wrong';
        }
    },
    methods: {
        goBack() {
            this.$router.go(-1);
        },
        goHome() {
            this.$router.push('/');
        }
    }
}
</script>

<style scoped>
.error-page {
    padding: 2rem;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.error-code {
    font-size: 4rem;
    font-weight: 700;
    color: #4F46E5;
    margin-bottom: 1rem;
}

.error-title {
    font-size: 2rem;
    color: #1F2937;
    font-weight: 600;
}

.error-message {
    color: #6B7280;
    font-size: 1.1rem;
}

.error-actions {
    margin-top: 2rem;
}

.btn {
    padding: 0.5rem 1.5rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-1px);
}
</style> 