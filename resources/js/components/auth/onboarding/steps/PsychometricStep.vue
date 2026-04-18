<template>
  <div class="space-y-6">
    <!-- Loading State -->
    <div
      v-if="isLoading"
      class="flex flex-col items-center justify-center py-16"
    >
      <div class="relative w-20 h-20 mb-6">
        <div
          class="absolute inset-0 rounded-full border-4 border-purple-500/20"
        ></div>
        <div
          class="absolute inset-0 rounded-full border-4 border-transparent border-t-purple-500 animate-spin"
        ></div>
        <div
          class="absolute inset-3 rounded-full bg-gradient-to-br from-purple-500/20 to-blue-500/20 flex items-center justify-center"
        >
          <svg
            class="w-6 h-6 text-purple-400"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
            />
          </svg>
        </div>
      </div>
      <p class="text-gray-400 text-lg font-medium">Loading assessment...</p>
      <p class="text-gray-500 text-sm mt-1">
        Preparing your personalized questions
      </p>
    </div>

    <!-- Main Content -->
    <template v-else-if="currentQuestion && !psychometricTest.isComplete">
      <!-- Question Card -->
      <div
        class="bg-gradient-to-br from-gray-800/60 to-gray-900/60 rounded-2xl p-6 border border-gray-600/30"
      >
        <!-- Question Text -->
        <div class="mb-6">
          <div class="flex items-start gap-3 mb-4">
            <span
              class="flex-shrink-0 w-8 h-8 rounded-lg bg-purple-500/20 border border-purple-500/30 flex items-center justify-center text-purple-400 font-bold text-sm"
            >
              Q{{ psychometricTest.currentQuestion }}
            </span>
            <h3 class="text-xl text-white font-medium leading-relaxed">
              {{ currentQuestion.question_text }}
            </h3>
          </div>
        </div>

        <!-- Options Grid -->
        <div class="grid grid-cols-1 gap-3">
          <button
            v-for="(option, index) in currentQuestion.options"
            :key="option.id"
            @click="selectAnswer(option.id)"
            class="group relative w-full text-left p-4 rounded-xl border transition-all duration-300 overflow-hidden"
            :class="{
              'border-purple-500/50 bg-gradient-to-r from-purple-500/20 to-blue-500/20 shadow-lg shadow-purple-500/10':
                psychometricTest.answers[currentQuestion.id] === option.id,
              'border-gray-600/40 bg-gray-800/30 hover:border-purple-500/30 hover:bg-gray-800/50':
                psychometricTest.answers[currentQuestion.id] !== option.id,
            }"
          >
            <!-- Hover gradient effect -->
            <div
              class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-blue-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
              :class="{
                'opacity-100':
                  psychometricTest.answers[currentQuestion.id] === option.id,
              }"
            ></div>

            <div class="relative flex items-center gap-4">
              <!-- Option Letter Badge -->
              <span
                class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center text-sm font-bold transition-all duration-300"
                :class="{
                  'bg-gradient-to-br from-purple-500 to-blue-500 text-white shadow-lg shadow-purple-500/30':
                    psychometricTest.answers[currentQuestion.id] === option.id,
                  'bg-gray-700/50 text-gray-400 group-hover:bg-gray-700 group-hover:text-gray-300 border border-gray-600/40':
                    psychometricTest.answers[currentQuestion.id] !== option.id,
                }"
              >
                {{ ["A", "B", "C", "D"][index] }}
              </span>

              <!-- Option Text -->
              <span
                class="flex-1 transition-colors duration-300"
                :class="{
                  'text-white font-medium':
                    psychometricTest.answers[currentQuestion.id] === option.id,
                  'text-gray-300 group-hover:text-white':
                    psychometricTest.answers[currentQuestion.id] !== option.id,
                }"
              >
                {{ option.option_text }}
              </span>

              <!-- Selected Checkmark -->
              <div
                v-if="
                  psychometricTest.answers[currentQuestion.id] === option.id
                "
                class="flex-shrink-0 w-6 h-6 rounded-full bg-green-500/20 border border-green-500/30 flex items-center justify-center"
              >
                <svg
                  class="w-3.5 h-3.5 text-green-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="3"
                    d="M5 13l4 4L19 7"
                  />
                </svg>
              </div>
            </div>
          </button>
        </div>

        <!-- Navigation -->
        <div
          class="flex justify-between items-center pt-6 mt-6 border-t border-gray-700/30"
        >
          <button
            v-if="psychometricTest.currentQuestion > 1"
            @click="$emit('previous')"
            class="px-5 py-2.5 bg-gray-700/50 hover:bg-gray-600/50 text-gray-300 hover:text-white rounded-xl border border-gray-600/40 transition-all duration-200 flex items-center gap-2"
          >
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15 19l-7-7 7-7"
              />
            </svg>
            Previous
          </button>
          <div v-else></div>
        </div>
      </div>
    </template>

    <!-- Results Card - SHOWN WHEN ALL QUESTIONS ARE COMPLETE -->
    <div
      v-else-if="psychometricTest.isComplete"
      class="bg-gradient-to-br from-green-600/20 to-blue-600/20 rounded-2xl p-8 border border-green-500/30"
    >
      <div class="text-center">
        <div
          class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6"
        >
          <svg class="w-8 h-8 text-white" viewBox="0 0 448 512">
            <path
              fill="currentColor"
              d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-12.5 32.8 0 45.3l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"
            />
          </svg>
        </div>

        <h3 class="text-2xl font-bold text-white mb-4">
          You've Just Trained Your MY AIO!
        </h3>
        <p class="text-gray-300 mb-6">
          Thanks for sharing how you think and build. MY AIO now has what it
          needs to tailor smarter recommendations and growth strategies for your
          business
        </p>
      </div>
    </div>

    <!-- Error State -->
    <div
      v-else
      class="bg-gradient-to-br from-gray-800/80 to-gray-900/80 rounded-2xl p-8 border border-gray-600/30 text-center"
    >
      <div class="relative w-20 h-20 mx-auto mb-6">
        <div class="absolute inset-0 rounded-full bg-red-500/20"></div>
        <div
          class="absolute inset-2 rounded-full bg-red-500/10 flex items-center justify-center"
        >
          <svg
            class="w-10 h-10 text-red-400"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
            />
          </svg>
        </div>
      </div>

      <h3 class="text-xl text-white font-bold mb-2">
        Unable to Load Questions
      </h3>
      <button
        @click="$emit('retry')"
        class="px-6 py-3 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-medium rounded-xl transition-all duration-200 shadow-lg shadow-purple-500/20 flex items-center gap-2 mx-auto"
      >
        <svg
          class="w-4 h-4"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
          />
        </svg>
        Try Again
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: "PsychometricStep",
  props: {
    psychometricTest: { type: Object, required: true },
    currentQuestion: { type: Object, default: null },
    isLoading: { type: Boolean, default: false },
  },
  emits: ["select-answer", "previous", "retry"],
  setup(props, { emit }) {
    const selectAnswer = (optionId) => {
      // Emit both question ID and option ID
      emit("select-answer", props.currentQuestion.id, optionId);
    };

    const getBusinessTypeName = (type) => {
      const types = {
        A: "The Go-Getter",
        B: "The Planner",
        C: "The People Person",
        D: "The Steady Hand",
      };
      return types[type] || "Unknown Type";
    };

    return {
      selectAnswer,
      getBusinessTypeName,
    };
  },
};
</script>
