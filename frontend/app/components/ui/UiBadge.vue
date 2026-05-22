<template>
  <span :class="[baseClass, variantClass, sizeClass]">
    <slot />
  </span>
</template>

<script setup lang="ts">
interface Props {
  variant?: "success" | "warning" | "danger" | "info" | "neutral";
  size?: "sm" | "md";
}

const props = withDefaults(defineProps<Props>(), {
  variant: "neutral",
  size: "sm",
});

const baseClass = "inline-flex items-center font-medium rounded-full";

const sizeClass = computed(() => ({
  sm: "px-2 py-0.5 text-xs",
  md: "px-2.5 py-1 text-xs",
}[props.size]));

const variantClass = computed(() => ({
  success: "bg-emerald-100 text-emerald-700",
  warning: "bg-amber-100 text-amber-700",
  danger: "bg-red-100 text-red-700",
  info: "bg-sky-100 text-sky-700",
  neutral: "bg-slate-100 text-slate-600",
}[props.variant]));
</script>
