<template>
  <div class="min-h-screen bg-gray-900 text-white relative overflow-hidden">
    <!-- Gradient blurred background like register -->
    <div style="
          position: fixed;
            width: 550px;
            height: 302.51px;
          left: -160px;
          top: 10vh;
            background: linear-gradient(
                122.06deg,
                rgba(40, 159, 250, 0.6) 36.66%,
                rgba(50, 118, 241, 0.6) 56.54%,
                rgba(155, 0, 189, 0.6) 69.79%,
                rgba(234, 14, 150, 0.6) 96.29%
            );
            filter: blur(100px);
            transform: rotate(-40.72deg);
          z-index: 0;
            "></div>
    <div style="
          position: fixed;
          width: 55vw;
          height: 45vh;
          right: -15vw;
          bottom: 10vh;
          background: linear-gradient(
            122.06deg,
            rgba(234, 14, 150, 0.5) 36.66%,
            rgba(155, 0, 189, 0.5) 56.54%,
            rgba(50, 118, 241, 0.5) 69.79%,
            rgba(40, 159, 250, 0.5) 96.29%
          );
          filter: blur(110px);
          transform: rotate(25deg);
          z-index: 0;
        "></div>

    <!-- Centered content wrapper -->
    <div class="max-w-7xl mx-auto p-6 relative z-10">
    <!-- Top nav-like header with logo and CTA -->
    <div class="mb-10 flex items-center justify-between relative z-10">
      <div class="flex items-center gap-3">
         <!-- Logo -->
      <div class="mb-8">
        <div class="flex space-x-3">
          <div class="blurred-gradient"></div>
          <img src="https://myaio.com/wp-content/uploads/2025/04/AIO-2.png" alt="MyAIO Logo"
            class="h-10 w-auto object-contain" onerror="this.style.display='none'" />
          <div>
            <h1 class="text-white text-2xl mt-1 font-semibold mb-0">MyAIO</h1>
            <span class="text-sm text-gray-400 pl-9">Your growth co-founder</span>
          </div>
        </div>
      </div>
      </div>
      <a href="/register" class="px-4 py-2 text-sm border border-gray-700 rounded-lg text-gray-100 hover:bg-gray-800">Get Started</a>
    </div>

    <!-- Hero -->
    <div class="text-center mb-12 relative z-10">
      <div class="inline-flex items-center gap-2 text-xs px-3 py-1 rounded-full border border-gray-700 mb-4 text-gray-300">✱ CONTACT PAGE</div>
      <h1 class="text-4xl md:text-6xl font-extrabold leading-tight text-white">
        Get in touch with us for
        <br class="hidden md:block" />
        more information
      </h1>
      <p class="mt-4 text-gray-400 max-w-2xl mx-auto">If you need help or have a question, we're here for you</p>
    </div>

    <!-- Contact card -->
    <div class="flex justify-center mb-10">
      <div class="w-full max-w-3xl">
        <div class="flex items-center gap-3 mb-6">
          <div class="shrink-0 rounded-lg bg-blue-600/20 p-2 text-blue-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
          </div>
          <h3 class="text-lg font-semibold text-white mt-2">Get in Touch</h3>
        </div>

        <div class="bg-gray-800/70 border border-gray-700 rounded-xl p-6">
          <div class="space-y-4">
            <!-- Phone -->
            <div class="flex items-center gap-4">
              <div class="shrink-0 rounded-lg bg-indigo-600/20 p-2 text-indigo-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2 5a2 2 0 012-2h3.28a2 2 0 011.789 1.106l1.12 2.24a2 2 0 01-.45 2.31L8.62 10.38a16.001 16.001 0 006 6l1.723-1.12a2 2 0 012.31-.45l2.24 1.12A2 2 0 0121 17.72V21a2 2 0 01-2 2h-1C8.82 23 1 15.18 1 5V4a2 2 0 011-1z" />
                </svg>
              </div>
              <div class="flex-1">
                <div class="text-sm text-gray-400">Call us</div>
                <div class="text-base font-semibold text-white">+1 (855) 918‑5940</div>
              </div>
              <a href="tel:+18559185940" class="text-xs px-3 py-1 rounded-lg border border-gray-600 hover:bg-gray-700 text-gray-300">Call now</a>
            </div>

            <!-- Email -->
            <div class="flex items-center gap-4">
              <div class="shrink-0 rounded-lg bg-emerald-600/20 p-2 text-emerald-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <div class="flex-1">
                <div class="text-sm text-gray-400">Email</div>
                <div class="text-base font-semibold text-white">support@myaio.com</div>
              </div>
              <a href="mailto:support@myaio.com" class="text-xs px-3 py-1 rounded-lg border border-gray-600 hover:bg-gray-700 text-gray-300">Send email</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    </div>
  </div>
</template>

<script>
import { reactive, ref } from 'vue'
import axiosInstance from '../../plugins/axios'

export default {
  setup() {
    const form = reactive({ name: '', email: '', subject: '', message: '' })
    const loading = ref(false)
    const success = ref(false)
    const error = ref('')

    const submit = async () => {
      error.value = ''
      success.value = false
      loading.value = true
      try {
        // Placeholder: adjust endpoint when backend is ready
        await axiosInstance.post('support/contact', form)
        success.value = true
        form.name = ''
        form.email = ''
        form.subject = ''
        form.message = ''
      } catch (e) {
        error.value = e?.response?.data?.message || 'Failed to send message'
      } finally {
        loading.value = false
      }
    }

    return { form, loading, success, error, submit }
  }
}
</script>

<style scoped>
</style>
