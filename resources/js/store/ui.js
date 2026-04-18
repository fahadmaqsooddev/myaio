import { defineStore } from 'pinia'

export const useUiStore = defineStore('ui', {
  state: () => ({
    // Whether the primary sidebar (icons column) is visible
    isSidebarOpen: true,
    // Whether the submenu panel (the wider right panel) is open
    isSubmenuOpen: false,
  }),
  actions: {
    setSidebarOpen(val) {
      this.isSidebarOpen = !!val
    },
    toggleSidebar() {
      this.isSidebarOpen = !this.isSidebarOpen
    },
    setSubmenuOpen(val) {
      this.isSubmenuOpen = !!val
    },
  },
})
