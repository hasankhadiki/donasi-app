<template>
  <div>
    <div class="flex border-b border-slate-200">
      <button
        v-for="tab in tabs"
        :key="tab.value"
        class="flex-1 py-2.5 text-sm font-medium text-center transition-colors border-b-2"
        :class="
          modelValue === tab.value
            ? 'text-amber-600 border-amber-600'
            : 'text-slate-500 border-transparent hover:text-slate-700'
        "
        @click="$emit('update:modelValue', tab.value)"
      >
        {{ tab.label }}
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
interface Tab {
  value: string;
  label: string;
}

defineProps<{
  tabs: Tab[];
  modelValue: string;
}>();

defineEmits<{ "update:modelValue": [value: string] }>();
</script>
