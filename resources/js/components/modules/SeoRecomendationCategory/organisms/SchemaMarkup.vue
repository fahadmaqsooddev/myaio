<template>
  <div
    class="bg-surface-inner rounded-3xl p-6 md:p-7 border border-gray-800/70"
  >
    <!-- Top bar -->
    <div class="flex items-center justify-between">
      <div class="text-xl md:text-2xl font-semibold text-white">
        Schema Markup
      </div>

      <div class="flex items-center gap-2">
        <!-- <button
          class="text-xs px-3 py-1.5 rounded bg-white/10 hover:bg-white/15 text-white/80 border border-white/10"
          @click="$emit('refresh')"
          title="Refresh"
        >
          Refresh
        </button> -->
        <button
          class="text-xs px-3 py-1.5 rounded bg-white/10 hover:bg-white/15 text-white/80 border border-white/10"
          @click="downloadPdf"
        >
          Download
        </button>
      </div>
    </div>

    <!-- Controls: ONLY the @type selector -->
    <div class="mt-5">
      <select
        v-model="selectedType"
        class="bg-[#0f1117] text-white/90 rounded-lg border border-white/10 px-3 py-2 focus:outline-none"
      >
        <option v-for="t in uniqueTypes" :key="t" :value="t">{{ t }}</option>
      </select>
    </div>

    <!-- Preview -->
    <div class="mt-4">
      <div class="text-white/80 mb-2">Schema preview</div>

      <div class="relative">
        <pre class="codeblock" :class="{ 'is-empty': prettyJson.length === 0 }">
        <code>{{ prettyJson || '{ }' }}</code></pre>
        <div 
          class="cursor-default absolute top-2 right-2 text-xs px-3 py-1 rounded bg-green-300/10 hover:bg-green-300/15 text-green-500/80 border-1 border-green-300/10"
          v-if="isCopied"
        >
          Copied
        </div>
        <button
          class="absolute top-2 right-2 text-xs px-3 py-1 rounded bg-white/10 hover:bg-white/15 text-white/80 border border-white/10"
          @click="copy"
          v-else
        >
          Copy
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, watch, watchEffect } from "vue";
import { useSeoStore } from "@/store/seoIssues";
import { jsPDF } from "jspdf";

const props = defineProps({
  tablesData: { type: Array, default: () => [] }, // optional fallback
});
defineEmits(["refresh"]);

const SCHEMA_KEY = "schemaMarkup";
const seoStore = useSeoStore();
const isCopied = ref(false)

// Prefer store; fall back to prop
const rowsFromStore = computed(() => seoStore.getIssues?.(SCHEMA_KEY) || []);
const data = computed(() =>
  rowsFromStore.value?.length ? rowsFromStore.value : props.tablesData
);

// Collect unique @types
const uniqueTypes = computed(() => {
  const set = new Set();
  for (const s of data.value) {
    const t = s?.["@type"];
    if (Array.isArray(t)) t.forEach((x) => x && set.add(x));
    else if (t) set.add(t);
  }
  return Array.from(set).sort();
});

// Default to first type automatically
const selectedType = ref("");
watchEffect(() => {
  if (!selectedType.value && uniqueTypes.value.length > 0) {
    selectedType.value = uniqueTypes.value[0];
  }
});

// Filter strictly by selected type (no "All types" option)
const filtered = computed(() => {
  if (!selectedType.value) return [];
  return data.value.filter((s) => {
    const t = s?.["@type"];
    return Array.isArray(t)
      ? t.includes(selectedType.value)
      : t === selectedType.value;
  });
});

const prettyJson = computed(() => {
  try {
    return JSON.stringify(filtered.value, null, 2);
  } catch {
    return "";
  }
});

function copy() {
  navigator.clipboard?.writeText(prettyJson.value || "{}");
  isCopied.value = true;
  setTimeout(()=>{ isCopied.value = false} ,1500)
}

// REPLACE your current downloadPdf() with this:
function downloadPdf() {
  const fileName = `schema-${selectedType.value || "schema"}.pdf`;
  const title = `Schema Markup – ${selectedType.value || ""}`;
  const json = prettyJson.value || "{}";

  const doc = new jsPDF({ unit: "pt", format: "a4" });
  const pageWidth = doc.internal.pageSize.getWidth();
  const pageHeight = doc.internal.pageSize.getHeight();
  const margin = 40;
  const contentWidth = pageWidth - margin * 2;

  doc.setFont("courier", "normal");
  doc.setFontSize(12);
  doc.text(title, margin, margin);

  doc.setFontSize(10);
  const lines = doc.splitTextToSize(json, contentWidth);
  let y = margin + 22;
  const lineHeight = 14;

  for (const line of lines) {
    if (y + lineHeight > pageHeight - margin) {
      doc.addPage();
      y = margin;
    }
    doc.text(line, margin, y);
    y += lineHeight;
  }

  doc.save(fileName);
}

// "Download PDF" -> opens a print-friendly window so users can Save as PDF
</script>
<style scoped>
.codeblock {
  background: #0b0e13;
  color: #e5e7eb;
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 12px;
  padding: 14px 44px 14px 14px;
  white-space: pre-wrap;
  word-break: break-word;
  max-height: 480px;
  overflow: auto;
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas,
    "Liberation Mono", "Courier New", monospace;
  font-size: 13px;
  line-height: 1.5;
}
.codeblock.is-empty {
  color: #94a3b8;
}
.codeblock code {
  display: block;
}
</style>
