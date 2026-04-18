// src/services/responseHandler.js
export async function handleResponse(promiseOrFn, { successMsg, errorMsg, retryFn } = {}) {
  const isFn = typeof promiseOrFn === "function";
  const exec = isFn ? promiseOrFn : () => promiseOrFn;

  try {
    const res = await exec();
    const apiMessage = res?.data?.message ?? null;
    const finalMessage = apiMessage || successMsg || null;

    return { success: true, data: res.data, message: finalMessage };
  } catch (error) {
    const status = error?.response?.status;
    const serverData = error?.response?.data;

    const apiErrorMsg =
      (typeof serverData === "string" ? serverData : null) ||
      serverData?.message ||
      serverData?.error ||
      serverData?.errors?.[0]?.message ||
      null;

    const safeMessage =
      apiErrorMsg || errorMsg || mapToSafeMessage(status, error?.code, error?.message);

    return { success: false, error: safeMessage, status, raw: error };
  }
}

function mapToSafeMessage(status, code) {
  if (status === 408 || code === "ECONNABORTED") return "Request timed out";
  if (status === 429) return "Too many requests, please try again later";
  if (status === 401) return "You’re not signed in";
  if (status === 403) return "You don’t have permission to do that";
  if (status === 404) return "We couldn’t find what you requested";
  if (status >= 500) return "The server is having an issue";
  return "Something went wrong. Please try again.";
}
