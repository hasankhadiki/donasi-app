<template>
  <div class="relative flex items-center my-4">
    <div class="flex-grow border-t border-slate-200" />
    <span v-if="label" class="mx-3 text-xs text-slate-400">{{ label }}</span>
    <div v-if="label" class="flex-grow border-t border-slate-200" />
  </div>
</template>

<script setup lang="ts">
defineProps<{ label?: string }>();
</script>
