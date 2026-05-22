<template>
  <label class="flex items-center gap-2 cursor-pointer" :class="{ 'opacity-50 cursor-not-allowed': disabled }">
    <input
      type="checkbox"
      :checked="modelValue"
      :disabled="disabled"
      class="h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500"
      @change="$emit('update:modelValue', ($event.target as HTMLInputElement).checked)"
    />
    <span class="text-sm text-slate-700">{{ label }}</span>
  </label>
</template>

<script setup lang="ts">
interface Props {
  modelValue?: boolean;
  label: string;
  disabled?: boolean;
}

withDefaults(defineProps<Props>(), { disabled: false });
defineEmits<{ "update:modelValue": [value: boolean] }>();
</script>
