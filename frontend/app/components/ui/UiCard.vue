<template>
  <div class="bg-white rounded-xl shadow-sm" :class="paddingClass">
    <slot />
  </div>
</template>

<script setup lang="ts">
const props = withDefaults(defineProps<{ padding?: "sm" | "md" | "lg" }>(), { padding: "md" });

const paddingClass = computed(() => ({
  sm: "p-3",
  md: "p-4",
  lg: "p-5",
}[props.padding]));
</script>
