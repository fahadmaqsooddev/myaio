<template>
  <div class="login-container">

    <!-- Login Card -->
    <div class="login-card">
      <h2 class="login-title">Forgot Password</h2>
      <p class="mt-2 mb-4 text-center text-sm text-gray-400">
        Enter your email address and we'll send you a link to reset your password.
      </p>

      <form @submit.prevent="handleSubmit" class="login-form">
        <Input v-model="email" name="email" type="email" required label="Email Address" placeholder="ceo@myaio.com"
          autocomplete="username" />

        <Button type="submit" :disabled="isLoading" buttonText="Send Reset Link" :showIcon="false"
          :isLoading="isLoading" loadingText="Sending..." />

        <div class="forgot-password-container">
          <a href="/login" class="forgot-password-link">Back to Login</a>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../store/auth'
import { useNotificationStore } from '../../store/notification'
import axios from '../../interceptors/http'
import Button from '../common/Button.vue'
import Input from '../common/Input.vue'

export default {
  name: 'LoginForm',
  components: {
    Button,
    Input
  },
  setup() {
    const router = useRouter()
    const authStore = useAuthStore()
    const notificationStore = useNotificationStore()

    const isLoading = ref(false)
    const email = ref('');

    const handleSubmit = async () => {
      isLoading.value = true;
      try {
        await axios.post('forgot-password', { email: email.value });
        notificationStore.success('Password reset link has been sent to your email.');
        email.value = '';
      } catch (error) {
        notificationStore.error(error.response?.data?.message || 'Failed to send reset link. Please try again.');
      } finally {
        isLoading.value = false;
      }
    };

    return {
      email,
      isLoading,
      handleSubmit
    }
  }
}
</script>

<style scoped>
.login-container {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  background: linear-gradient(180deg, #181824 0%, #231F2A 100%);
  padding: 2rem 1rem;
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

/* Hero Section */
.hero-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 3rem;
  text-align: center;
}

.logo-container {
  margin-bottom: 2rem;
}

.logo {
  height: 4rem;
  width: auto;
}

.hero-title {
  font-size: 3rem;
  font-weight: 800;
  color: white;
  margin-bottom: 1rem;
  letter-spacing: -0.025em;
  line-height: 1.1;
}

.hero-description {
  font-size: 1.25rem;
  color: #D1D5DB;
  max-width: 32rem;
  margin-bottom: 2.5rem;
  font-weight: 500;
  line-height: 1.6;
}

/* Login Card */
.login-card {
  width: 100%;
  max-width: 28rem;
  background: rgba(35, 31, 42, 0.9);
  border: 1px solid #A259FF;
  border-radius: 1rem;
  padding: 2.5rem;
  backdrop-filter: blur(10px);
  margin-top: 2rem;
}

.login-title {
  font-size: 1.875rem;
  font-weight: 700;
  color: white;
  text-align: center;
  letter-spacing: -0.025em;
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 1.75rem;
}

/* Forgot Password */
.forgot-password-container {
  display: flex;
  justify-content: flex-end;
}

.forgot-password-link {
  font-size: 1rem;
  color: #D1D5DB;
  text-decoration: underline;
  transition: color 0.2s ease-in-out;
}

.forgot-password-link:hover {
  color: #A259FF;
}

/* Footer */
.footer-section {
  margin-top: 3rem;
  text-align: center;
}

.footer-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: white;
  margin-bottom: 0.5rem;
  letter-spacing: -0.025em;
}

.footer-subtitle {
  font-size: 1.125rem;
  color: #D1D5DB;
}

/* Responsive Design */
@media (max-width: 640px) {
  .login-container {
    padding: 1rem;
  }

  .hero-title {
    font-size: 2.25rem;
  }

  .hero-description {
    font-size: 1.125rem;
  }

  .login-card {
    padding: 2rem;
  }
}

@media (max-width: 480px) {
  .hero-title {
    font-size: 2rem;
  }

  .hero-description {
    font-size: 1rem;
  }

  .login-card {
    padding: 1.5rem;
  }

  .login-title {
    font-size: 1.625rem;
  }
}
</style>