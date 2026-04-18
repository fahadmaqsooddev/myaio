let googleMapsApiPromise = null
let loadedApiKey = null

export default function loadGoogleMapsApi(apiKey) {
  if (loadedApiKey !== apiKey) {
    googleMapsApiPromise = null
    loadedApiKey = apiKey
  }

  if (!apiKey) {
    console.error("❌ Google Maps API key is required")
    return Promise.reject(new Error("API key is required"))
  }

  if (!googleMapsApiPromise) {
    googleMapsApiPromise = new Promise((resolve, reject) => {
      if (window.google && window.google.maps) {
        resolve(window.google)
        return
      }

      const existingScript = document.querySelector('script[src*="maps.googleapis.com"]')
      if (existingScript) {
        existingScript.remove()
      }

      const script = document.createElement("script")
      script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places`
      script.async = true
      script.defer = true
      script.onload = () => {
        if (window.google && window.google.maps) {
          resolve(window.google)
        } else {
          reject(new Error("Google Maps failed to load"))
        }
      }
      script.onerror = () => reject(new Error("Failed to load Google Maps script"))
      document.head.appendChild(script)
    })
  }
  return googleMapsApiPromise
}
