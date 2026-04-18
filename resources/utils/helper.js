import countriesJson from '../../resources/js/components/assets/country.json'

export function buildStats(
    stats,
    labelFormatter = (groupKey, metricKey) => `${titleize(metricKey)}`
  ) {
    const out = {};
    for (const w of (Object.keys(stats) ?? [])) {
      const groupKey = w;
      const record = groupKey != null ? stats?.[groupKey] : undefined;
      const entries = Object.entries(record ?? {});
      out[groupKey] = {
        titles: entries.map(([metricKey]) => labelFormatter(groupKey, metricKey)),
        values: entries.map(([, value]) => value),
      };
    }
    return out;
}
export function titleize(key) {
    return String(key ?? '')
      .replace(/([a-z0-9])([A-Z])/g, '$1 $2')
      .replace(/[_-]/g, ' ')
      .trim()
      .replace(/\b\w/g, m => m.toUpperCase())
  }
export function buildOptionsFromList(list, suffix = '',suffix_start=true) {
    return (list ?? []).map((item) => {
      const key = String(item);
      const cap = key.charAt(0).toUpperCase() + key.slice(1);
      const name = suffix ? suffix_start ? `${cap} ${suffix}`: `${suffix} ${cap}` : cap;
      return { key, name };
    });
  }

export function buildKeyToChildKeys(dict) {
    return (Object.keys(dict) ?? []).reduce((acc, item) => {
        const k = item;
        acc[k] = Object.keys(dict?.[k] ?? {}).map((key)=>({key,name:dict?.[k][key].name}));
        return acc;
    }, {});
}
export const chartTypes ={
    line:"line",
    stack_bar:"stack_bar",
    bar:"bar"
}

export function getCurrencySymbol(code, locale = 'en-US') {
  try {
    const parts = new Intl.NumberFormat(locale, {
      style: 'currency',
      currency: code,
      currencyDisplay: 'narrowSymbol', // prefer $, £, €, etc.
    }).formatToParts(1);

    const sym = parts.find(p => p.type === 'currency')?.value;
    if (sym) return sym;
  } catch (_) {
    // fall through to fallback map
  }

  // Fallbacks (extend as needed)
  const fallback= {
    USD: '$',
    CAD: '$',
    AUD: '$',
    NZD: '$',
    EUR: '€',
    GBP: '£',
    INR: '₹',
    JPY: '¥',
    CNY: '¥',
    KRW: '₩',
    RUB: '₽',
    BRL: 'R$',
    MXN: '$',
    CHF: 'CHF',
    SEK: 'kr',
    NOK: 'kr',
    DKK: 'kr',
    PLN: 'zł',
    TRY: '₺',
    AED: 'د.إ',
    SAR: '﷼',
    THB: '฿',
    VND: '₫',
    NGN: '₦',
    ZAR: 'R',
  };

  return fallback[code.toUpperCase()] ?? code.toUpperCase();
}

export const deepMerge = (a, b) => {
  const out = Array.isArray(a) ? [...a] : { ...a }
  for (const k of Object.keys(b || {})) {
    const v = b[k]
    out[k] = (v && typeof v === 'object' && !Array.isArray(v))
      ? deepMerge(out[k] || {}, v)
      : v
  }
  return out
}


export function rgbToRgba(src, a) {
  const m = src.match(/rgb\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*\)/i);
  if (!m) return src; // fallback
  const alpha = Math.max(0, Math.min(1, Number(a)));
  const [r, g, b] = m.slice(1).map(n => Math.max(0, Math.min(255, +n)));
  return `rgba(${r},${g},${b},${alpha})`;
}

export const formatNumber = (n) => {
  if (n === null || n === undefined) return ''
  const num = typeof n === 'string' ? Number(n) : n
  if (!Number.isFinite(num)) return String(n)

  const sign = num < 0 ? '-' : ''
  const abs = Math.abs(num)

  const units = [
    { v: 1e9, s: 'B' },
    { v: 1e6, s: 'M' },
    { v: 1e3, s: 'K' },
  ]

  for (const { v, s } of units) {
    if (abs >= v) {
      const val = Math.round((abs / v) * 10) / 10
      const str = val.toFixed(1).replace(/\.0$/, '')
      return `${sign}${str}${s}`
    }
  }

  return `${sign}${abs.toLocaleString()}`
}
export function getLocationLogo(location) {
  if (!location) return '';
  if (typeof location === 'string') {
    // just return flag emoji or empty string for now
    const map = {
      US: '🇺🇸',
      CA: '🇨🇦',
      AU: '🇦🇺',
      GB: '🇬🇧',
      DE: '🇩🇪'
    };
    return map[location] || '';
  }

  if (location.flag) {
    return location.flag; // already formatted
  }

  return '';
}


export function withTimeout(promise, timeoutMs = 5000) {
  return Promise.race([
    promise,
    new Promise((_, reject) =>
      setTimeout(() => reject(new Error("Request timed out")), timeoutMs)
    ),
  ]);
}

// Title tag thresholds
export const TITLE_TAG_LIMITS = {
  STANDARD: 60,
  GOOD_MIN: 30,
  PERFECT_MIN: 50
};

// Meta description thresholds
export const META_DESC_LIMITS = {
  STANDARD: 160,
  GOOD_MIN: 70,
  PERFECT_MIN: 110
};
