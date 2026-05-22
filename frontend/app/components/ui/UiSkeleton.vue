<template>
  <div class="animate-pulse bg-slate-200 rounded" :class="shapeClass" :style="customStyle" />
</template>

<script setup lang="ts">
interface Props {
  shape?: "rect" | "circle" | "text";
  width?: string;
  height?: string;
}

const props = withDefaults(defineProps<Props>(), { shape: "rect" });

const shapeClass = computed(() => ({
  rect: "rounded-lg",
  circle: "rounded-full",
  text: "rounded h-4",
}[props.shape]));

const customStyle = computed(() => ({
  width: props.width ?? (props.shape === "circle" ? "40px" : "100%"),
  height: props.height ?? (props.shape === "circle" ? "40px" : props.shape === "text" ? "16px" : "100px"),
}));
</script>
