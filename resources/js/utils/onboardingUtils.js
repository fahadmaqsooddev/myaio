/**
 * Check onboarding completion based on user data FROM DATABASE
 * @param {Object} userData - User data from auth store (fetched from backend)
 * @returns {Object} - { completed: boolean, nextStep: number|null, reason: string }
 */
export function checkOnboardingCompletion(userData) {
  console.log("checkOnboardingCompletion called with:", userData)

  if (!userData) {
    console.warn("⚠️ No user data provided to checkOnboardingCompletion")
    return { completed: false, nextStep: 1, reason: "No user data available" }
  }

  const lastStep = userData.last_step || 0

  console.log("🔍 User last_step from backend:", lastStep)

  // If last_step is 7 or higher, user has completed all steps including "All Set" click
  if (lastStep >= 7) {
    markOnboardingComplete()
    return { completed: true, nextStep: null, reason: "All steps completed" }
  }

  // If last_step is 6, psychometric is complete but "All Set" not clicked yet
  if (lastStep === 6) {
    return { completed: false, nextStep: 6, reason: "Click 'All Set' to finalize setup" }
  }

  // Otherwise, route to the next incomplete step
  // last_step indicates the LAST completed step, so next step is last_step + 1
  const nextStep = lastStep + 1

  const stepReasons = {
    1: "User information incomplete",
    2: "Plugin not activated",
    3: "Website keywords not provided",
    4: "Local keywords not provided",
    5: "Integrations incomplete",
    6: "Psychometric test not completed",
  }

  return {
    completed: false,
    nextStep: nextStep,
    reason: stepReasons[nextStep] || "Onboarding incomplete",
  }
}

/**
 * Mark onboarding as complete (localStorage cache only)
 */
export function markOnboardingComplete() {
  localStorage.setItem("onboarding_complete", "true")
  localStorage.removeItem("onboarding_state")
}

/**
 * Mark onboarding as incomplete
 */
export function markOnboardingIncomplete() {
  localStorage.removeItem("onboarding_complete")
}

/**
 * Reset onboarding state (useful for testing or re-onboarding)
 */
export function resetOnboardingState() {
  localStorage.removeItem("onboarding_complete")
  localStorage.removeItem("onboarding_state")
  localStorage.removeItem("onboarding_progress")
}

/**
 * Start onboarding process (reset completion status)
 */
export function startOnboarding() {
  localStorage.removeItem("onboarding_complete")
  localStorage.setItem("onboarding_progress", "1")
}

/**
 * Get current onboarding progress
 * @returns {number} - Current step number (1-6)
 */
export function getCurrentOnboardingProgress() {
  try {
    const stored = localStorage.getItem("onboarding_progress")
    return stored ? Number.parseInt(stored) : 1
  } catch {
    return 1
  }
}

/**
 * Check if user has completed onboarding (based on database data)
 * @param {Object} userData - User data from auth store (from backend)
 * @returns {boolean} - True if onboarding is complete
 */
export function isOnboardingComplete(userData) {
  const status = checkOnboardingCompletion(userData)
  return status.completed
}

/**
 * Ensure onboarding completion is properly maintained
 * This function should be called after login to verify completion status
 * @param {Object} userData - User data from auth store (from backend)
 */
export function ensureOnboardingCompletion(userData) {
  const status = checkOnboardingCompletion(userData)

  if (status.completed) {
    // All steps are complete, mark as complete in cache
    markOnboardingComplete()
    return true
  }

  return false
}

/**
 * Get the next incomplete onboarding step
 * @param {Object} userData - User data from auth store (from backend)
 * @returns {number|null} - Next incomplete step number or null if complete
 */
export function getNextIncompleteStep(userData) {
  const status = checkOnboardingCompletion(userData)
  return status.nextStep
}

/**
 * Set current onboarding progress
 */
export function setCurrentOnboardingProgress(step) {
  try {
    if (step >= 1 && step <= 7) {
      localStorage.setItem("onboarding_progress", step.toString())
      console.log(`Onboarding progress set to step ${step}`)
    } else {
      console.warn(`Invalid onboarding step: ${step}. Must be between 1 and 7.`)
    }
  } catch (error) {
    console.error("Error setting onboarding progress:", error)
  }
}
