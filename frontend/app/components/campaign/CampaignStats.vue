<template>
  <div class="grid grid-cols-3 gap-2">
    <div class="bg-slate-50 rounded-lg p-3 text-center">
      <p class="text-sm font-bold text-amber-600">{{ formatNumber(donors) }}</p>
      <p class="text-[10px] text-slate-500 mt-0.5">Donatur</p>
    </div>
    <div class="bg-slate-50 rounded-lg p-3 text-center">
      <p class="text-sm font-bold text-amber-600">{{ formatRupiah(collected) }}</p>
      <p class="text-[10px] text-slate-500 mt-0.5">Terkumpul</p>
    </div>
    <div class="bg-slate-50 rounded-lg p-3 text-center">
      <p class="text-sm font-bold text-amber-600">
        {{ daysLeft !== null ? daysLeft : '-' }}
      </p>
      <p class="text-[10px] text-slate-500 mt-0.5">
        {{ daysLeft !== null ? 'Hari Lagi' : 'Tanpa Batas' }}
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { formatRupiah, formatNumber } from '~/utils/formatters';

defineProps<{
  donors: number;
  daysLeft: number | null;
  collected: number;
  target: number;
}>();
</script>
