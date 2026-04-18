// src/store/network.js
import { defineStore } from "pinia";

function normalizeBanner(input, fallbackType = "error") {
  if (!input) return null;

  // Accept string or object
  const payload = typeof input === "string" ? { message: input } : { ...input };

  // Ensure type
  payload.type = payload.type || fallbackType;

  // Require non-empty message to render
  const msg = typeof payload.message === "string" ? payload.message.trim() : "";
  if (!msg) return null;

  // Normalize optional fields
  if (payload.code == null && payload.type === "success") payload.code = 200;

  return {
    type: payload.type, // 'error' | 'success'
    message: msg,
    code: payload.code != null ? payload.code : 0,
    headline: payload.headline, // optional title
    retry: typeof payload.retry === "function" ? payload.retry : undefined,
    autoRetryIn:
      typeof payload.autoRetryIn === "number" && payload.autoRetryIn > 0
        ? payload.autoRetryIn
        : undefined,
    _dev: payload._dev !== undefined ? payload._dev : undefined, // dev payload
  };
}

export const useNetworkStore = defineStore("network", {
  state: () => ({
    /**
     * Single banner object or null:
     * {
     *   type: 'error' | 'success',
     *   message: string,
     *   code?: number,
     *   headline?: string,
     *   retry?: () => Promise<void>,
     *   autoRetryIn?: number,
     *   _dev?: any
     * }
     */
    error: null,   // kept for backwards compatibility with components
    _timer: null,  // internal auto-hide timer
  }),

  actions: {
    /** Low-level: set any banner; will ignore if no non-empty message */
    setBanner(input, { autoHideMs } = {}) {
      // Clear previous timer & banner
      this.clear();

      const normalized = normalizeBanner(input, input && input.type ? input.type : "error");
      if (!normalized) {
        // No message → keep banner cleared
        return;
      }

      this.error = normalized;

      // Auto-hide behavior (default: success hides in 3s, errors persist)
      const defaultMs = normalized.type === "success" ? 3000 : 0;
      const ms =
        typeof autoHideMs === "number" ? autoHideMs : defaultMs;

      if (ms > 0) {
        this._timer = setTimeout(() => this.clear(), ms);
      }
    },

    /** Convenience: error banner (string or object) */
    setError(input, opts = {}) {
      const normalized = normalizeBanner(input, "error");
      if (!normalized) {
        this.clear();
        return;
      }
      // Errors persist by default unless caller overrides
      const { autoHideMs = 0 } = opts;
      this.setBanner(normalized, { autoHideMs });
    },

    /** Convenience: success banner (string or object) */
    setSuccess(messageOrObj, opts = {}) {
      const input =
        typeof messageOrObj === "string"
          ? { type: "success", message: messageOrObj }
          : { ...messageOrObj, type: "success" };

      // Success auto-hides in 3s by default unless overridden
      const { autoHideMs = 3000 } = opts;
      this.setBanner(input, { autoHideMs });
    },

    /** Clear banner + timers */
    clear() {
      if (this._timer) {
        clearTimeout(this._timer);
        this._timer = null;
      }
      this.error = null;
    },
  },
});
