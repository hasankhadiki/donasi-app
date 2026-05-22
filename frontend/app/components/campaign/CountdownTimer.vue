<template>
  <!-- Expired -->
  <div v-if="isExpired" class="flex items-center gap-2 bg-red-50 border border-red-100 rounded-2xl px-4 py-3">
    <svg class="w-4 h-4 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <p class="text-sm font-semibold text-red-500">Campaign telah berakhir</p>
  </div>

  <!-- Countdown -->
  <div v-else class="bg-white border border-slate-100 rounded-2xl px-4 py-3 flex items-center gap-3 shadow-sm">
    <!-- Icon -->
    <div class="w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
      <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
    </div>

    <div class="flex-1">
      <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wide mb-1.5">Sisa Waktu</p>
      <div class="flex items-center gap-2">
        <div
          v-for="(unit, i) in timeUnits"
          :key="unit.label"
          class="flex items-center gap-2"
        >
          <!-- Unit block -->
          <div class="text-center">
            <div class="bg-amber-50 rounded-xl px-2.5 py-1 min-w-[40px]">
              <p class="text-base font-bold text-amber-700 tabular-nums leading-none">
                {{ String(unit.value).padStart(2, '0') }}
              </p>
            </div>
            <p class="text-[9px] text-slate-400 font-medium mt-0.5">{{ unit.label }}</p>
          </div>
          <!-- Separator -->
          <span v-if="i < timeUnits.length - 1" class="text-amber-300 font-bold text-base leading-none mb-3">:</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useIntervalFn } from '@vueuse/core'

const props = defineProps<{ deadline: string }>()

const now = ref(Date.now())

// Update setiap detik jika deadline dalam hitungan jam, menit jika lebih jauh
useIntervalFn(() => { now.value = Date.now() }, 1_000)

const diffMs = computed(() => new Date(props.deadline).getTime() - now.value)
const isExpired = computed(() => diffMs.value <= 0)

const timeUnits = computed(() => {
  if (isExpired.value) return []
  const totalSec = Math.floor(diffMs.value / 1_000)
  const days = Math.floor(totalSec / 86400)
  const hours = Math.floor((totalSec % 86400) / 3600)
  const minutes = Math.floor((totalSec % 3600) / 60)
  const seconds = totalSec % 60

  // Jika lebih dari 1 hari: tampilkan hari, jam, menit
  if (days > 0) {
    return [
      { value: days, label: 'Hari' },
      { value: hours, label: 'Jam' },
      { value: minutes, label: 'Menit' },
    ]
  }

  // Jika kurang dari 1 hari: tampilkan jam, menit, detik
  return [
    { value: hours, label: 'Jam' },
    { value: minutes, label: 'Menit' },
    { value: seconds, label: 'Detik' },
  ]
})
</script>