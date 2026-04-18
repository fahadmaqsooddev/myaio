<template>
  <div>
    <h2 class="text-lg md:text-xl font-semibold text-white mb-4 md:mb-6">Scholar Grades</h2>
    
    <!-- First Row of Score Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 md:gap-6 mb-4 md:mb-6">
      <ScoreCard
        title="Overall score"
        :score="scores.overall?.score"
        :label="scores.overall?.label"
        icon-type="check"
      />
      
      <ScoreCard
        title="Content clarity"
        :score="scores.contentClarity?.score"
        :label="scores.contentClarity?.label"
        icon-type="check"
      />
      
      <ScoreCard
        title="Factuality"
        :score="scores.factuality?.score"
        :label="scores.factuality?.label"
        icon-type="flag"
      />
      
      <ScoreCard
        title="Human effort"
        :score="scores.humanEffort?.score"
        :label="scores.humanEffort?.label"
        icon-type="users"
      />
      
      <ScoreCard
        title="Information gain"
        :score="scores.informationGain?.score"
        :label="scores.informationGain?.label"
        icon-type="search"
      />
    </div>

    <!-- Second Row of Score Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 md:gap-6 mb-4 md:mb-6">
      <ScoreCard
        title="Content freshness"
        :score="scores.contentFreshness?.score"
        :label="scores.contentFreshness?.label"
        icon-type="refresh"
      />
      
      <ScoreCard
        title="User intent"
        :score="scores.userIntent?.score"
        :label="scores.userIntent?.label"
        icon-type="info"
      />
      
      <ScoreCard
        title="Entity score"
        :score="scores.entityScore?.score"
        :label="scores.entityScore?.label"
        icon-type="star"
      />
      
      <ScoreCard
        title="Contextual flow"
        :score="scores.contextualFlow?.score"
        :label="scores.contextualFlow?.label"
        icon-type="code"
      />
      
      <ScoreCard
        title="Numerical content"
        :score="scores.numericalContent?.score"
        :label="scores.numericalContent?.label"
        icon-type="table"
      />
    </div>

    <!-- Third Row of Score Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4 md:gap-6">
      <ScoreCard
        title="Query Relevance"
        :score="scores.queryRelevance?.score"
        :label="scores.queryRelevance?.label"
        icon-type="search"
      />
      
      <ScoreCard
        title="Readability"
        :score="scores.readability?.score"
        :label="scores.readability?.label"
        icon-type="document"
      />
    </div>
  </div>
</template>

<script setup>
import ScoreCard from './ScoreCard.vue'

const props = defineProps({
  scores: {
    type: Object,
    required: true
  }
})
</script>
