// Shared helper to read project_data and derive the domain
const PROJECT_DATA_KEY = 'project_data'

/**
 * Safely reads and parses JSON from localStorage
 * @param {string} key - The localStorage key to read
 * @returns {Object|null} - Parsed JSON object or null if not found/invalid
 */
function readLocalStorageJson(key) {
  try {
    const raw = localStorage.getItem(key)
    if (!raw) return null
    return JSON.parse(raw)
  } catch (error) {
    console.warn(`Failed to parse localStorage item '${key}':`, error)
    return null
  }
}

/**
 * Extracts domain from project data stored in localStorage
 * @param {string} defaultDomain - Fallback domain if extraction fails
 * @returns {string} - Extracted domain or default domain
 */
export function getDomainFromProjectData(defaultDomain = 'podium.com') {
  // Debug: Log what we're working with
  console.log('Getting domain from project data...')
  
  const projectData = readLocalStorageJson(PROJECT_DATA_KEY)
  console.log('Project data:', projectData)
  
  if (!projectData) {
    console.log('No project data found, using default domain:', defaultDomain)
    return defaultDomain
  }
  
  // Fixed: Added 'projectData.' before '.url'
  const url = projectData.url
  console.log('URL from project data:', url)
  
  if (!url || typeof url !== 'string') {
    console.log('Invalid URL in project data, using default domain:', defaultDomain)
    return defaultDomain
  }

  // Method 1: Try using URL constructor (most reliable)
  try {
    const parsed = new URL(url)
    if (parsed.hostname && parsed.hostname.length > 0) {
      console.log('Successfully extracted domain using URL constructor:', parsed.hostname)
      return parsed.hostname
    }
  } catch (error) {
    console.log('URL constructor failed, trying manual cleanup:', error.message)
    // fall back to manual cleanup
  }

  // Method 2: Manual cleanup for URLs that don't have protocol
  try {
    let cleaned = url.trim()
    
    // Remove protocol if present
    cleaned = cleaned.replace(/^https?:\/\//i, '')
    
    // Remove www. prefix if present
    cleaned = cleaned.replace(/^www\./i, '')
    
    // Take only the domain part (before first slash)
    cleaned = cleaned.split('/')[0]
    
    // Remove port if present
    cleaned = cleaned.split(':')[0]
    
    if (cleaned && cleaned.length > 0) {
      console.log('Successfully extracted domain using manual cleanup:', cleaned)
      return cleaned
    }
  } catch (error) {
    console.warn('Manual cleanup failed:', error)
  }

  console.log('All extraction methods failed, using default domain:', defaultDomain)
  return defaultDomain
}

/**
 * Sets project data in localStorage
 * @param {Object} projectData - The project data to store
 */
export function setProjectData(projectData) {
  try {
    localStorage.setItem(PROJECT_DATA_KEY, JSON.stringify(projectData))
    console.log('Project data saved successfully:', projectData)
  } catch (error) {
    console.error('Failed to save project data:', error)
  }
}

/**
 * Gets the full project data from localStorage
 * @returns {Object|null} - Project data object or null if not found
 */
export function getProjectData() {
  return readLocalStorageJson(PROJECT_DATA_KEY)
}

/**
 * Clears project data from localStorage
 */
export function clearProjectData() {
  try {
    localStorage.removeItem(PROJECT_DATA_KEY)
    console.log('Project data cleared')
  } catch (error) {
    console.error('Failed to clear project data:', error)
  }
}

/**
 * Validates if a URL string is properly formatted
 * @param {string} url - URL to validate
 * @returns {boolean} - True if valid URL
 */
export function isValidUrl(url) {
  try {
    new URL(url)
    return true
  } catch {
    // Try adding protocol and test again
    try {
      new URL(`https://${url}`)
      return true
    } catch {
      return false
    }
  }
}

/**
 * Normalizes a URL by ensuring it has a protocol
 * @param {string} url - URL to normalize
 * @returns {string} - Normalized URL with protocol
 */
export function normalizeUrl(url) {
  if (!url || typeof url !== 'string') return ''
  
  const trimmed = url.trim()
  
  // If it already has a protocol, return as-is
  if (/^https?:\/\//i.test(trimmed)) {
    return trimmed
  }
  
  // Add https:// if missing
  return `https://${trimmed}`
}

/**
 * Debug function to check current project data state
 */
export function debugProjectData() {
  console.group('Project Data Debug')
  console.log('localStorage project_data:', localStorage.getItem(PROJECT_DATA_KEY))
  console.log('Parsed project data:', getProjectData())
  console.log('Extracted domain:', getDomainFromProjectData())
  console.groupEnd()
}
