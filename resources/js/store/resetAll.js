// src/store/resetAll.js
import { useAuthStore } from "@/store/auth";
import { useNetworkStore } from "@/store/network";
import { useGSCStore } from "@/store/useGSCStore";
import { useGSCKeywordsStore } from "@/store/useGSCKeywordsStore";
import { useGSCPagesStore } from "@/store/useGSCPagesStore";
import { usePageExplorerStore } from "@/store/pageExplorer";
import { useSeoIssuesStore } from "@/store/seoIssues"; 
const APP_STORAGE_KEYS = [
  "gscOverviewData",
  "gscKeywordsData",
  "gscPagesData",
  "gscMetrics",
  "gscRanking",
  "gscOrganicTrafficDist",
  "pageExplorerData",
  "user",
  "auth_token",
  "project_url",
];

const APP_STORAGE_PREFIXES = [
  // "aio_", // e.g. if you namespace keys
];

function clearLocalStorageKeys(keys) {
  keys.forEach((k) => {
    try { localStorage.removeItem(k); } catch {}
  });
}

function clearLocalStorageByPrefixes(prefixes) {
  if (!prefixes.length) return;
  const toRemove = [];
  for (let i = 0; i < localStorage.length; i++) {
    const k = localStorage.key(i);
    if (k && prefixes.some((p) => k.startsWith(p))) {
      toRemove.push(k);
    }
  }
  toRemove.forEach((k) => {
    try { localStorage.removeItem(k); } catch {}
  });
}

export function resetAllStoresAndCaches() {
  const auth = useAuthStore();
  const network = useNetworkStore();
  const gsc = useGSCStore();
  const gscKeywords = useGSCKeywordsStore();
  const gscPages = useGSCPagesStore();
  const pageExplorer = usePageExplorerStore();
  const seoIssues = useSeoIssuesStore();        // 👈 add


  // Reset Pinia stores (support both $reset and reset)
  auth.$reset?.();        auth.reset?.();
  network.$reset?.();     network.reset?.();

  gsc.$reset?.();         gsc.reset?.();
  gscKeywords.$reset?.(); gscKeywords.reset?.();
  gscPages.$reset?.();    gscPages.reset?.();

  pageExplorer.$reset?.();
  pageExplorer.reset?.();
  pageExplorer.clear?.(); // you already implemented clear()
  seoIssues.$reset?.();   seoIssues.reset?.();

  // Clear localStorage
  clearLocalStorageKeys(APP_STORAGE_KEYS);
  clearLocalStorageByPrefixes(APP_STORAGE_PREFIXES);

  // Optionally clear sessionStorage
  // sessionStorage.clear();
}
