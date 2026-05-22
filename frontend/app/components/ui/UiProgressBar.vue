<template>
  <div>
    <div v-if="label || showPercent" class="flex justify-between text-xs text-slate-500 mb-1">
      <span v-if="label">{{ label }}</span>
      <span v-if="showPercent">{{ value }}%</span>
    </div>
    <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
      <div
        class="h-full rounded-full transition-all duration-700 ease-out"
        :class="barColor"
        :style="{ width: `${value}%` }"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
interface Props {
  value: number;
  label?: string;
  showPercent?: boolean;
  color?: "amber" | "accent" | "danger";
}

const props = withDefaults(defineProps<Props>(), {
  showPercent: false,
  color: "amber",
});

const barColor = computed(() => ({
  amber: "bg-amber-500",
  accent: "bg-accent-500",
  danger: "bg-red-500",
}[props.color]));
</script>
