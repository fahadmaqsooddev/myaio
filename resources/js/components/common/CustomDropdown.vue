<template>
  <div class="relative" ref="dropdownContainer">
    <!-- Trigger element -->
    <div @click="toggleDropdown" ref="trigger">
      <slot name="trigger" :isOpen="isOpen">
        <!-- Default trigger if no custom trigger provided -->
         <button
           type="button"
           class="flex items-center justify-between w-full px-4 py-2 text-left rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
           :class="[triggerClasses, { 'ring-2 ring-blue-500 border-blue-500': isOpen }]" 
           :style="backgroundColor ? `background-color: ${backgroundColor} !important` : ''"
         >
           <span class="text-black" :class="triggerTextClass">{{ triggerText || "Select option" }}</span>
          <svg
            class="w-5 h-5 transition-transform duration-200"
            :class="{ 'rotate-180': isOpen }"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 9l-7 7-7-7"
            />
          </svg>
        </button>
      </slot>
    </div>

    <!-- Dropdown content -->
    <Transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 translate-y-1"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 translate-y-1"
    >
      <div
        v-if="isOpen"
        class="absolute z-[999] mt-1 bg-white rounded-lg shadow-lg"
        :class="[
          dropdownPosition === 'top' ? 'bottom-full mb-1 mt-0' : 'top-full',
          panelClasses,
          dropdownClass,
        ]"
        @click.stop
        style="border: .5px solid #B0B0B0;"
      >
        <div class="max-h-[200px] overflow-y-auto custom-scroll bg-[#18182C] rounded-lg">
          <slot name="content" :close="closeDropdown">
            <div class="px-4 py-2 text-gray-500">No content provided</div>
          </slot>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script>
import { ref, onMounted, onUnmounted, watch, nextTick } from "vue";

// Global dropdown manager to ensure only one dropdown is open at a time
const activeDropdown = ref(null);

export default {
  name: "CustomDropdown",
  props: {
    triggerText: {
      type: String,
      default: "",
    },
    dropdownClass: {
      type: String,
      default: "",
    },
    closeOnItemClick: {
      type: Boolean,
      default: true,
    },
    position: {
      type: String,
      default: "auto", // 'auto', 'top', 'bottom'
      validator: (value) => ["auto", "top", "bottom"].includes(value),
    },
      panelClasses: {
      type: String,
      default: "bg-white border border-gray-300"
   },
    triggerClasses: {
       type: String,
       // keep current look as default
       default: "bg-white border border-gray-300 hover:bg-gray-50"
     },
     triggerTextClass: {
       type: String,
       default: "text-black"
     },
     backgroundColor: {
      type: String,
      default: "bg-white"
     },
  },
  emits: ["open", "close", "toggle"],
  setup(props, { emit }) {
    const isOpen = ref(false);
    const dropdownContainer = ref(null);
    const trigger = ref(null);
    const dropdownPosition = ref("bottom");
    const dropdownId = ref(Math.random().toString(36).substr(2, 9));

    const calculatePosition = async () => {
      if (props.position !== "auto") {
        dropdownPosition.value = props.position;
        return;
      }

      await nextTick();
      if (!dropdownContainer.value) return;

      const rect = dropdownContainer.value.getBoundingClientRect();
      const windowHeight = window.innerHeight;
      const spaceBelow = windowHeight - rect.bottom;
      const spaceAbove = rect.top;

      // If there's more space above and not enough space below, show dropdown on top
      dropdownPosition.value =
        spaceBelow < 200 && spaceAbove > spaceBelow ? "top" : "bottom";
    };

    const openDropdown = async () => {
      // Close any other open dropdown
      if (activeDropdown.value && activeDropdown.value !== dropdownId.value) {
        // Emit close event to other dropdowns
        window.dispatchEvent(
          new CustomEvent("closeAllDropdowns", {
            detail: { exceptId: dropdownId.value },
          })
        );
      }

      activeDropdown.value = dropdownId.value;
      isOpen.value = true;
      await calculatePosition();
      emit("open");
      emit("toggle", true);
    };

    const closeDropdown = () => {
      isOpen.value = false;
      if (activeDropdown.value === dropdownId.value) {
        activeDropdown.value = null;
      }
      emit("close");
      emit("toggle", false);
    };

    const toggleDropdown = () => {
      if (isOpen.value) {
        closeDropdown();
      } else {
        openDropdown();
      }
    };

    const handleClickOutside = (event) => {
      if (
        dropdownContainer.value &&
        !dropdownContainer.value.contains(event.target)
      ) {
        closeDropdown();
      }
    };

    const handleCloseAllDropdowns = (event) => {
      if (event.detail.exceptId !== dropdownId.value) {
        closeDropdown();
      }
    };

    const handleEscapeKey = (event) => {
      if (event.key === "Escape" && isOpen.value) {
        closeDropdown();
      }
    };

    onMounted(() => {
      document.addEventListener("click", handleClickOutside);
      document.addEventListener("keydown", handleEscapeKey);
      window.addEventListener("closeAllDropdowns", handleCloseAllDropdowns);
    });

    onUnmounted(() => {
      document.removeEventListener("click", handleClickOutside);
      document.removeEventListener("keydown", handleEscapeKey);
      window.removeEventListener("closeAllDropdowns", handleCloseAllDropdowns);

      // Clean up if this was the active dropdown
      if (activeDropdown.value === dropdownId.value) {
        activeDropdown.value = null;
      }
    });

    // Watch for content changes and recalculate position
    watch(isOpen, (newValue) => {
      if (newValue) {
        nextTick(() => calculatePosition());
      }
    });

    return {
      isOpen,
      dropdownContainer,
      trigger,
      dropdownPosition,
      toggleDropdown,
      closeDropdown,
      openDropdown,
    };
  },
};
</script>

<style scoped>
.custom-scroll::-webkit-scrollbar {
  width: 6px;
}
.custom-scroll::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scroll::-webkit-scrollbar-thumb {
  background-color: rgba(0, 0, 0, 0.2);
  border-radius: 4px;
}
/* Additional styles can be added here if needed */
</style>
