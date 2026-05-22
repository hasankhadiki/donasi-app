<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    :class="[
      'inline-flex items-center justify-center gap-2 font-semibold rounded-xl transition-colors',
      'disabled:cursor-not-allowed',
      sizeClass,
      variantClass,
    ]"
  >
    <UiSpinner v-if="loading" size="sm" />
    <slot />
  </button>
</template>

<script setup lang="ts">
interface Props {
  variant?: "amber" | "secondary" | "danger" | "ghost";
  size?: "sm" | "md" | "lg";
  loading?: boolean;
  disabled?: boolean;
  type?: "button" | "submit" | "reset";
}

const props = withDefaults(defineProps<Props>(), {
  variant: "amber",
  size: "md",
  loading: false,
  disabled: false,
  type: "button",
});

const sizeClass = computed(() => ({
  sm: "px-3 py-1.5 text-xs",
  md: "px-4 py-2.5 text-sm",
  lg: "w-full py-3 text-sm",
}[props.size]));

const variantClass = computed(() => ({
  amber: "bg-amber-600 text-white hover:bg-amber-700 active:bg-amber-800 disabled:bg-slate-300",
  secondary: "border border-amber-600 text-amber-600 hover:bg-amber-50 active:bg-amber-100 disabled:border-slate-300 disabled:text-slate-400",
  danger: "bg-red-500 text-white hover:bg-red-600 active:bg-red-700 disabled:bg-slate-300",
  ghost: "text-slate-600 hover:bg-slate-100 active:bg-slate-200",
}[props.variant]));
</script>
