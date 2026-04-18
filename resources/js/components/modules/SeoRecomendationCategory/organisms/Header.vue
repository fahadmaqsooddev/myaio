<template>
    <div class="flex items-center justify-between">
      <!-- Left: Title + stat + bulk actions -->
        <div class="flex items-center gap-3">
          <div class="text-xl font-semibold text-white">{{ title }}</div>
          <div class="text-text-item text-sm font-medium bg-surface-inner py-2 px-3 rounded-lg">
            {{ fixedCount }} of {{ totalCount }} fixed
          </div>
        </div>

      <CategoryActions
         v-if="hasEnableAll || hasRollbackAll"
        @deploy-all="$emit('deploy-all')"
        @rollback-all="$emit('rollback-all')"
        @refine="$emit('refine')"
        class="my-2"
    />
    </div>
  </template>
  
  <script setup lang="ts">
  import CategoryActions from '../molecule/CategoryActions.vue'
  import FeedbackActions from '../molecule/FeedbackActions.vue'
  
  defineProps<{
    title: string
    fixedCount: number
    totalCount: number
    hideCompliant: boolean
    vote?: 'up'|'down'|null
    hasEnableAll?: boolean
    hasRollbackAll?: boolean
    
  }>()
  
  defineEmits<{
    (e:'update:hideCompliant', v:boolean): void
    (e:'deploy-all'): void
    (e:'rollback-all'): void
    (e:'vote', v:'up'|'down'): void
    (e:'help'): void
    (e:'refine'): void
  }>()
  </script>
  