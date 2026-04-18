<script setup>
import { ref } from "vue";
import IntentChips from "./IntentChips.vue";

const props = defineProps({
  title: { type: String, required: true },
  lastUpdated: { type: String, required: true },
  intents: { type: Array, default: () => [] }
});
const emit = defineEmits(["goBack", "export", "addToList"]);

const listMenuOpen = ref(false);
const listOptions = ["Default list", "Marketing", "To Research"];
const selectedList = ref(listOptions[0]);
</script>

<template>
    <div class="flex flex-wrap items-center justify-between gap-4 px-4 py-3">
        <div class="flex items-center gap-3">
        <!-- back button -->
        <button
            class="rounded-lg p-2 hover:bg-zinc-800 transition"
            aria-label="Go back"
            @click="emit('goBack')"
        >
            <svg viewBox="0 0 448 512" class="h-5 w-5"><path fill="currentColor" d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H109.3L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z"/></svg>
        </button>

        <div class="text-lg font-medium">
            {{ title }}
            <button class="align-middle -mt-1 ml-1 opacity-80 hover:opacity-100">
                <svg viewBox="0 0 320 512" class="h-4 w-4"><path fill="currentColor" d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9S301 192 288 192H32c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/></svg>
            </button>
            <!-- Intents -->
           <div class="flex flex-wrap gap-2">
                <span
                    v-for="(i,idx) in intents"
                    :key="idx"
                    class="px-2 py-1 rounded-md text-xs uppercase tracking-wide bg-white/10 border border-white/15"
                >
                    {{ i }}
                </span>
            </div>
        </div>
        </div>

        <div class="flex items-center gap-3">
        <!-- <div class="text-base text-zinc-400 font-bold flex items-center">
            Last Updated: {{ lastUpdated }}
            <button class="ml-2 rounded p-1 hover:bg-zinc-800" aria-label="Refresh">
            <svg viewBox="0 0 512 512" class="h-4 w-4"><path fill="currentColor" d="M371.2 122.9C340.3 96.2 300 80 256 80 158.8 80 80 158.8 80 256s78.8 176 176 176c39.7 0 76.2-13.1 105.6-35.2 10.6-8 25.6-5.8 33.6 4.8s5.8 25.6-4.8 33.6C353 463.3 306.4 480 256 480 132.3 480 32 379.7 32 256S132.3 32 256 32c57.3 0 109.6 21.5 149.2 56.9l30.5-30.5c6.6-6.6 15.6-10.3 25-10.3 19.5 0 35.3 15.8 35.3 35.3V200c0 13.3-10.7 24-24 24H365.1c-19.5 0-35.3-15.8-35.3-35.3 0-9.4 3.7-18.3 10.3-25l40.8-40.8z"/></svg>
            </button>
        </div> -->

        <!-- <button
            class="inline-flex items-center gap-2 rounded-lg border border-zinc-700 bg-zinc-800/60 px-3 py-2 text-sm hover:bg-zinc-800"
            @click="emit('export')"
        >
            <svg viewBox="0 0 384 512" class="h-4 w-4"><path fill="currentColor" d="M64 0C28.7 0 0 28.7 0 64V448c0 35.3 28.7 64 64 64H320c35.3 0 64-28.7 64-64V160H256c-17.7 0-32-14.3-32-32V0H64zM256 0V128H384L256 0zM216 232v102.1l31-31c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-72 72c-9.4 9.4-24.6 9.4-33.9 0l-72-72c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l31 31V232c0-13.3 10.7-24 24-24s24 10.7 24 24z"/></svg>
            Export
        </button> -->

        <div class="relative">
            <!-- <button
            class="inline-flex items-center gap-2 rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-sm hover:bg-zinc-800"
            @click="listMenuOpen = !listMenuOpen"
            >
            <svg viewBox="0 0 512 512" class="h-4 w-4 text-emerald-500"><path fill="currentColor" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 175c9.4 9.4 9.4 24.6 0 33.9L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0z"/></svg>
            Add to list
            <svg viewBox="0 0 320 512" class="h-3.5 w-3.5"><path fill="currentColor" d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9S301 192 288 192H32c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/></svg>
            </button> -->

            <div
            v-show="listMenuOpen"
            class="absolute right-0 mt-2 w-48 rounded-lg border border-zinc-700 bg-zinc-900 p-2 shadow-xl"
            >
            <div
                v-for="opt in listOptions"
                :key="opt"
                class="flex items-center justify-between rounded-md px-3 py-2 text-sm hover:bg-zinc-800 cursor-pointer"
                @click="selectedList = opt; listMenuOpen=false; emit('addToList', selectedList)"
            >
                <span>{{ opt }}</span>
                <span v-if="selectedList === opt" class="text-emerald-500">●</span>
            </div>
            </div>
        </div>
        </div>
    </div>
</template>
