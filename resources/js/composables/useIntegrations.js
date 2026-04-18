import { ref } from "vue"
import axios from "axios"
import { useAuthStore } from "../store/auth"

export function useIntegrations(showNotification, saveOnboardingState, activeStep) {
  const authStore = useAuthStore()

  // GSC state
  const isConnectingGSC = ref(false)
  const gscConnectError = ref("")
  const gscConnectSuccess = ref(false)

  // GBP state
  const isConnectingGBP = ref(false)
  const gbpConnectError = ref("")
  const gbpConnectSuccess = ref(false)

  // Connect GSC
  const connectGSC = async () => {
    try {
      saveOnboardingState()

      localStorage.setItem(
        "gsc_redirect_context",
        JSON.stringify({
          context: "onboarding",
          step: activeStep.value,
          timestamp: Date.now(),
        }),
      )

      const token = localStorage.getItem("token")
      const { data } = await axios.get("/api/gsc/auth-url", {
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
        },
        params: {
          redirect_context: "signup",
        },
      })

      const url = data?.auth_url
      if (url) {
        window.location.href = url
      }
    } catch (error) {
      console.error("Error getting GSC redirect URL:", error)
      showNotification("Failed to start GSC connection.", "error")
    }
  }

  // Connect GBP
  const connectGBP = async () => {
    try {
      saveOnboardingState()

      localStorage.setItem(
        "gbp_redirect_context",
        JSON.stringify({
          context: "onboarding",
          step: activeStep.value,
          ts: Date.now(),
        }),
      )

      isConnectingGBP.value = true

      const token = localStorage.getItem("token")
      const { data } = await axios.get("/oauth/google/redirect/signup", {
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
        },
      })

      const url = data?.auth_url
      if (url) {
        window.location.href = url
      } else {
        showNotification("Could not get GBP auth URL. Please try again.", "error")
      }
    } catch (e) {
      console.error("GBP auth URL error:", e)
      showNotification("Failed to start GBP connection.", "error")
    } finally {
      isConnectingGBP.value = false
    }
  }

  // Handle OAuth return
  const handleOAuthReturn = async (integrations, restoreOnboardingState, currentView) => {
    const params = new URLSearchParams(window.location.search)
    const code = params.get("code")
    const err = params.get("error")
    const successFlag = params.get("success")
    const gbpFlag = params.get("gbp")

    // Handle GSC success
    if (successFlag === "gsc_connected") {
      restoreOnboardingState()
      if (currentView.value !== "onboarding") {
        currentView.value = "onboarding"
      }
      authStore.updateGscConnectedStatus(true)
      integrations.gscConnected = true
      showNotification("Google Search Console connected successfully!", "success")
      cleanUrlParam("success")
    }

    // Handle GBP success
    if (gbpFlag === "connected") {
      restoreOnboardingState()
      if (currentView.value !== "onboarding") {
        currentView.value = "onboarding"
      }
      try {
        authStore.updateGbpConnectedStatus(true)
      } catch (e) {
        console.warn("Auth store missing updateGbpConnectedStatus:", e)
      }
      integrations.gbpConnected = true
      showNotification("Google Business Profile connected successfully!", "success")
      cleanUrlParam("gbp")
    }

    // Handle error
    if (err) {
      gscConnectError.value = `Authorization failed: ${err}`
      return
    }

    // Handle code callback
    if (code) {
      restoreOnboardingState()
      if (currentView.value !== "onboarding") {
        currentView.value = "onboarding"
      }

      try {
        const token = localStorage.getItem("token")
        const response = await axios.post(
          "/api/gsc/callback",
          { code },
          {
            headers: {
              Authorization: `Bearer ${token}`,
              "Content-Type": "application/json",
              Accept: "application/json",
            },
          },
        )

        if (response.status === 200) {
          integrations.gscConnected = true
          gscConnectSuccess.value = true
          showNotification("Google Search Console connected successfully!", "success")
        }
      } catch (error) {
        console.error("GSC callback error:", error)
        showNotification("Failed to connect Google Search Console", "error")
      }

      cleanUrlParams(["code", "scope", "authuser", "prompt", "hd"])
    }
  }

  // Helper to clean URL params
  const cleanUrlParam = (param) => {
    const url = new URL(window.location.href)
    url.searchParams.delete(param)
    window.history.replaceState({}, document.title, url.toString())
  }

  const cleanUrlParams = (params) => {
    const url = new URL(window.location.href)
    params.forEach((p) => url.searchParams.delete(p))
    window.history.replaceState({}, document.title, url.toString())
  }

  return {
    // GSC
    isConnectingGSC,
    gscConnectError,
    gscConnectSuccess,
    connectGSC,

    // GBP
    isConnectingGBP,
    gbpConnectError,
    gbpConnectSuccess,
    connectGBP,

    // OAuth handling
    handleOAuthReturn,
  }
}
