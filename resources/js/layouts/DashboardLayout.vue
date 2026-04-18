<template>
  <div class="flex flex-col bg-[#0B0B1F] h-screen overflow-hidden">
    <!-- Header - Fixed at top -->
    <Header class="fixed top-0 left-0 right-0 z-50 h-16" />
    
    <!-- Main Layout with padding for fixed header -->
    <div class="flex flex-1 pt-16 overflow-hidden">
      <!-- Sidebar - Fixed with proper z-index -->
      <aside class="fixed left-0 top-16 bottom-0 z-40 overflow-visible">
        <Sidebar @submenu-toggle="handleSubmenuToggle" />
      </aside>
      
      <!-- Main Content with dynamic margin based on submenu state -->
      <main 
        class="flex-1 transition-all duration-300 ease-in-out overflow-y-auto overflow-x-hidden -mt-5"
        :class="submenuOpen ? 'ml-[392px]' : 'ml-[90px]'"
        :style="{ position: 'relative', zIndex: 10 }"
      >
        <router-view v-slot="{ Component }">
          <component :is="Component" />
        </router-view>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import Sidebar from '../components/sidebar/Sidebar.vue';
import Header from '../components/common/Header.vue';

// Reactive state to track submenu open/closed
const submenuOpen = ref(false);

// Handler for submenu toggle events from Sidebar
const handleSubmenuToggle = (isOpen) => {
  submenuOpen.value = isOpen;
};
</script>

<style scoped>
/* Ensure proper stacking context */
aside {
  pointer-events: none; /* Allow clicks to pass through the wrapper */
}

aside > * {
  pointer-events: auto; /* Re-enable clicks on sidebar content */
}

/* Sidebar scrollbar styling */
aside::-webkit-scrollbar {
  width: 6px;
}

aside::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.05);
}

aside::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 3px;
}

aside::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.2);
}

/* Main content scrollbar styling */
main::-webkit-scrollbar {
  width: 8px;
}

main::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.05);
}

main::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 4px;
}

main::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.2);
}

/* Page transition animations */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>