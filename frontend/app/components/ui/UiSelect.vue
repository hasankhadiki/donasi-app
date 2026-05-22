<template>
  <div>
    <label v-if="label" :for="inputId" class="block text-sm font-medium text-slate-700 mb-1">
      {{ label }}
    </label>
    <select
      :id="inputId"
      :value="modelValue"
      class="input appearance-none bg-white"
      :class="{ 'border-red-400 focus:ring-red-400': error }"
      @change="$emit('update:modelValue', ($event.target as HTMLSelectElement).value)"
    >
      <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
      <option v-for="opt in options" :key="opt.value" :value="opt.value">
        {{ opt.label }}
      </option>
    </select>
    <p v-if="error" class="mt-1 text-xs text-red-500">{{ error }}</p>
  </div>
</template>

<script setup lang="ts">
interface SelectOption {
  value: string;
  label: string;
}

interface Props {
  modelValue?: string;
  options: SelectOption[];
  label?: string;
  error?: string;
  placeholder?: string;
}

defineProps<Props>();
defineEmits<{ "update:modelValue": [value: string] }>();

const inputId = useId();
</script>
