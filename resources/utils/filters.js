export function textMatches(value, mode, query) {

    const escapeRx =(s) => { return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') }
    if (!query) return true
    const raw  = String(value ?? '')
    const text = raw.toLowerCase()
    const qv   = String(query).toLowerCase()
    const wordRegex = new RegExp(`\\b${escapeRx(String(qv))}\\b`, 'i')
  
    if (mode === 'contains')      return text.includes(qv)
    if (mode === 'word')          return wordRegex.test(raw)
    if (mode === 'exact')         return text === qv
    if (mode === 'begins')        return text.startsWith(qv)
    if (mode === 'ends')          return text.endsWith(qv)
    if (mode === 'not_contains')  return !text.includes(qv)
    return true
  }
  
  export function rangeMatches(n, range) {
    if (!range) return true
    const from = range.from ?? 0
    const to   = range.to   ?? Infinity
    const v = Number(n)
    if (Number.isNaN(v)) return false
    return v >= from && v <= to
  }

  export function choiceMatches(subject, selected) {

    const selectedArr = Array.isArray(selected) ? selected  : (selected != null ? [selected] : []);
    if (selectedArr.length === 0) return true;
  
    const set = new Set(
      Array.isArray(subject) ? subject : (subject != null ? [subject] : [])
    );
  
    return selectedArr.some(code => set.has(code));
  }