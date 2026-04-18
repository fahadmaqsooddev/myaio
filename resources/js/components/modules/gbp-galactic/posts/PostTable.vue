<!-- PostsTable.vue -->
<template>

  <StcikyFilterTable
    :data="posts"
    :title="'Posts'"
    :filter-configs="filterConfigs"
    :search-placeholder="'Post Content'"
    :default-columns="['business', 'image', 'postContent', 'type', 'date', 'status']"
    :actions="['refresh', 'export']"
    :last-refreshed="'2 days ago'"
    :sticky-columns="1"
    row-actions
    @refresh="()=>{}"
    @export="()=>{}"
    @row-action="handleRowAction"
  />

</template>

<script setup>
import StcikyFilterTable from '../../../common/StcikyFilterTable.vue'
import { ref,reactive,watch } from 'vue'
const props = defineProps({
  posts: {
    type: Array,
    required: true
  }})

const emit = defineEmits(['update-post', 'view-post','delete-post'])

// Filter config (easy to add new filters later)
const filterConfigs = [
  {
    key: 'type',
    label: 'Type',
    options: [
      { value: '', label: 'Type' },
      { value: 'update', label: 'Update' },
      { value: 'event', label: 'Event' },
      { value: 'offer', label: 'Offer' }
    ]
  },
  {
    key: 'date',
    label: 'Date',
    options: [
      { value: '', label: 'Date' },
      { value: 'today', label: 'Today' },
      { value: 'week', label: 'This Week' },
      { value: 'month', label: 'This Month' }
    ]
  },
  {
    key: 'status',
    label: 'Status',
    options: [
      { value: '', label: 'Status' },
      { value: 'published', label: 'Published' },
      { value: 'draft', label: 'Draft' },
      { value: 'scheduled', label: 'Scheduled' }
    ]
  }
]

function handleRowAction({ type, row }) {
  if (type === 'delete') {
    emit('delete-post',row)
  }
}
</script>
