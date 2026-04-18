<template>
  <!-- Updated to use RegisterRefactored instead of old Register -->
  <RegisterRefactored :forceOnboarding="true" />
</template>

<script>
import RegisterRefactored from "./RegisterRefactored.vue";
export default {
  name: "Onboarding",
  components: { RegisterRefactored },
};
</script>
