<template>
  <div>
    <label v-if="label" :for="inputId" class="block text-sm font-medium text-slate-700 mb-1">
      {{ label }}
    </label>
    <textarea
      :id="inputId"
      :value="modelValue"
      :rows="rows"
      :placeholder="placeholder"
      class="input resize-none"
      :class="{ 'border-red-400 focus:ring-red-400': error }"
      @input="$emit('update:modelValue', ($event.target as HTMLTextAreaElement).value)"
    />
    <p v-if="error" class="mt-1 text-xs text-red-500">{{ error }}</p>
  </div>
</template>

<script setup lang="ts">
interface Props {
  modelValue?: string;
  label?: string;
  error?: string;
  rows?: number;
  placeholder?: string;
}

withDefaults(defineProps<Props>(), { rows: 3 });

defineEmits<{ "update:modelValue": [value: string] }>();

const inputId = useId();
</script>
