<template>
  <div class="flex flex-col h-screen w-screen overflow-hidden">
    <!-- Add Header here -->
    <Header />

    <!-- Rest of your layout -->
    <div class="flex flex-1 min-h-0">
      <Sidebar
        @selectModule="activeModule = $event"
        :activeModule="activeModule"
      />
      <main class="flex-1 min-h-0 overflow-y-auto bg-[#18191C] p-8">
        <component :is="currentModuleComponent" />
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import Sidebar from "../sidebar/Sidebar.vue";
import Header from "../common/Header.vue"; // ← This is the correct import path

import ProjectsModule from "../modules/ProjectsModule.vue";
import AuditModule from "../modules/AuditModule.vue";
import PPCModule from "../modules/PPCModule.vue";
import ContentModule from "../modules/ContentModule.vue";
import SiteMetricsModule from "../modules/SiteMetricsModule.vue";
import KeywordsModule from "../modules/keywords/KeywordsModule.vue";
import GBPModule from "../modules/GBPModule.vue";
import ReportBuilderModule from "../modules/ReportBuilderModule.vue";
import AuthorityBuildingModule from "../modules/AuthorityBuildingModule.vue";
import MoreModule from "../modules/MoreModule.vue";

const activeModule = ref("Projects");

const moduleMap = {
  Projects: ProjectsModule,
  "MY AIO & Audit": AuditModule,
  "MY AIO PPC": PPCModule,
  Content: ContentModule,
  "Site Metrics": SiteMetricsModule,
  Keywords: KeywordsModule,
  "GBP Galactic": GBPModule,
  "Report Builder": ReportBuilderModule,
  "Authority Building": AuthorityBuildingModule,
  More: MoreModule,
};

const currentModuleComponent = computed(
  () => moduleMap[activeModule.value] || ProjectsModule
);
</script>

<style scoped>
.card {
  border: none;
  border-radius: 10px;
}

.card-title {
  color: #4f46e5;
  font-weight: 600;
}

.badge {
  padding: 0.5em 1em;
  font-weight: 500;
}

.bg-primary {
  background-color: #4f46e5 !important;
}

.bg-secondary {
  background-color: #6b7280 !important;
}
</style>
