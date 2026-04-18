<template>
  <div
    class="w-72 bg-transparent flex flex-col min-h-[600px] text-text-muted bg-surface-inner p-7"
    :class="disabled ? 'is-disabled' : ''"   
  >
    <div class="mb-1 text-xl font-semibold text-white">
      Issue Categories
    </div>

    <div class="flex flex-col gap-1 text-base">
      <SidebarGroup
        v-for="cat in categories"
        :key="cat.key"
        :group="cat"
        :open="!!openState[cat.key]"
        :selected="selectedItem"
        :icons="sidebarIcons"
        :disabled="disabled"
        @toggle="onToggle(cat.key)"
        @select="onSelect"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { reactive, watch, onMounted } from "vue";
import SidebarGroup from "../molecule/SidebarGroup.vue";

type Category = { key: string; label: string; items: string[] };

const props = defineProps<{
  categories: Category[];
  selectedItem: string | null;
  sidebarIcons?: Record<string, any>;
  defaultOpenKeys?: string[];
  disabled?: boolean;
}>();

const emit = defineEmits<{ (e: "select", item: string): void }>();

const openState = reactive<Record<string, boolean>>({});

function initState(cats: Category[]) {
  const keys = new Set(cats?.map((c) => c.key) || []);
  Object.keys(openState).forEach((k) => { if (!keys.has(k)) delete openState[k]; });
  cats?.forEach((c) => {
    if (!(c.key in openState)) {
      openState[c.key] = !!props.defaultOpenKeys?.includes(c.key);
    }
  });
}

function onToggle(key: string) {
  if (props.disabled) return;
  openState[key] = !openState[key];
}

function onSelect(item: string) {
  if (props.disabled) return;
  emit("select", item);
}

onMounted(() => initState(props.categories));
watch(() => (props.categories || []).map(c => c.key).join(','), () => initState(props.categories));
watch(() => props.defaultOpenKeys, () => initState(props.categories));
</script>

<style scoped>
/* ✅ Force the not-allowed cursor on the whole region *and* typical interactive descendants */
.is-disabled { cursor: not-allowed !important; }
.is-disabled :deep(button),
.is-disabled :deep(a),
.is-disabled :deep([role="button"]),
.is-disabled :deep(input),
.is-disabled :deep(label),
.is-disabled :deep(li) {
  cursor: not-allowed !important;
}
</style>
