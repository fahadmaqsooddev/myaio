
import { ref, reactive } from "vue"
import { useRouter } from "vue-router"
import axiosInstance from "../plugins/axios"
import { handleResponse } from "../services/responseHandler"

export function useRegistration() {
  const router = useRouter()

  // Form data
  const formData = reactive({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
  })

  // OTP data
  const otpData = ref({
    otp: "",
    userId: null,
  })

  // UI state
  const loading = ref(false)
  const error = ref("")
  const successMessage = ref("")
  const registerStep = ref(1)
  const showPassword = ref(false)
  const showConfirmPassword = ref(false)

  // Notification state
  const notification = reactive({
    show: false,
    message: "",
    type: "info",
  })

  const showNotification = (message, type = "info") => {
    notification.message = message
    notification.type = type
    notification.show = true
  }

  const closeNotification = () => {
    notification.show = false
  }

  // Password visibility toggles
  const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value
  }

  const toggleConfirmPasswordVisibility = () => {
    showConfirmPassword.value = !showConfirmPassword.value
  }

  // Handle initial registration (send OTP)
  const handleValidation = async () => {
    if (formData.password !== formData.password_confirmation) {
      showNotification("Passwords do not match", "error")
      return false
    }

    if (formData.password.length < 8) {
      showNotification("Password must be at least 8 characters", "error")
      return false
    }

    loading.value = true
    error.value = ""
    successMessage.value = ""

    try {
      const response = await axiosInstance.post("/register", {
        full_name: formData.name,
        email: formData.email,
        password: formData.password,
        password_confirmation: formData.password_confirmation,
        last_step: 1,
      })

      if (response.data?.userId || response.data?.user_id) {
        otpData.value.userId = response.data.userId || response.data.user_id
        showNotification(response.data.message || "OTP sent to your email!", "success")
        registerStep.value = 2
        return true
      } else {
        showNotification("Registration initiated, but no user ID received", "warning")
        registerStep.value = 2
        return true
      }
    } catch (err) {
      handleRegistrationError(err)
      return false
    } finally {
      loading.value = false
    }
  }

  // Handle OTP verification
  const handleOtpVerification = async (authStore, personalInfo) => {
    loading.value = true
    error.value = ""
    successMessage.value = ""

    const res = await handleResponse(() =>
      axiosInstance.post(
        "/check_otp",
        {
          userId: otpData.value.userId,
          otp: otpData.value.otp,
          last_step: 1, // After registration, user is at step 1 (needs to onboard)
        },
        { _handled: true },
      ),
    )

    if (!res.success) {
      loading.value = false
      showNotification(res?.error || res?.message || "Registration failed", "error")
      return false
    }

    const d = res.data
    const token = d.access_token || d.token

    if (!token) {
      showNotification("No authentication token received. Please try again.", "error")
      return false
    }

    // Store auth data
    localStorage.setItem("token", token)
    const expiresIn = d.expires_in || 86400
    const expiration = Date.now() + expiresIn * 1000
    localStorage.setItem("tokenExpiration", String(expiration))

    if (d.user) {
      localStorage.setItem("user", JSON.stringify(d.user))
    }

    // Store prefill data for onboarding
    try {
      localStorage.setItem(
        "onboarding_prefill",
        JSON.stringify({
          full_name: formData.name,
          email: formData.email,
        }),
      )
    } catch (e) {
      console.warn("Failed to store onboarding prefill", e)
    }

    // Update personal info for onboarding
    if (personalInfo) {
      personalInfo.fullName = formData.name
      personalInfo.email = formData.email
    }

    showNotification("Account created successfully!", "success")
    loading.value = false
    return true
  }

  // Handle OTP input formatting
  const handleOtpInput = (event) => {
    let value = event.target.value.replace(/[^\d]/g, "")
    value = value.slice(0, 6)
    otpData.value.otp = value
    event.target.value = value.split("").join(" ")
  }

  // Error handler
  const handleRegistrationError = (err) => {
    console.error("Registration Error:", err)

    if (err.response?.status === 422) {
      const errors = err.response.data.errors
      if (errors) {
        const firstError = Object.values(errors)[0]
        showNotification(Array.isArray(firstError) ? firstError[0] : firstError, "error")
      } else {
        showNotification(err.response.data.message || "Validation failed", "error")
      }
    } else if (err.response?.status === 409) {
      showNotification("Email already exists. Please login instead.", "error")
    } else {
      const errorMessage =
        err.response?.data?.message || err.response?.data?.error || "Registration failed. Please try again."
      showNotification(errorMessage, "error")
    }
  }

  return {
    // State
    formData,
    otpData,
    loading,
    error,
    successMessage,
    registerStep,
    showPassword,
    showConfirmPassword,
    notification,

    // Methods
    showNotification,
    closeNotification,
    togglePasswordVisibility,
    toggleConfirmPasswordVisibility,
    handleValidation,
    handleOtpVerification,
    handleOtpInput,
  }
}
