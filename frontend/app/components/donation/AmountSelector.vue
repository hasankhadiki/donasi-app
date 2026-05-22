<template>
  <div class="space-y-4">
    <div class="flex items-center gap-2">
      <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
      <h2 class="text-sm font-bold text-slate-700">Nominal Donasi</h2>
    </div>

    <!-- Preset grid -->
    <div class="grid grid-cols-3 gap-2">
      <button
        v-for="preset in PRESETS"
        :key="preset"
        class="rounded-xl border py-3 text-xs font-bold transition-all duration-150 active:scale-95"
        :class="store.amount === preset
          ? 'border-amber-500 bg-amber-500 text-white shadow-sm shadow-amber-200'
          : 'border-slate-200 text-slate-600 hover:border-amber-300 hover:text-amber-600 bg-white'"
        @click="selectPreset(preset)"
      >
        {{ formatRupiah(preset) }}
      </button>
    </div>

    <!-- Custom input -->
    <div class="space-y-1">
      <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">
        Atau masukkan nominal lainnya
      </label>
      <div class="relative">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-slate-400 font-medium">Rp</span>
        <input
          :value="customInput"
          type="number"
          placeholder="1.000"
          class="w-full border rounded-xl pl-9 pr-3 py-2.5 text-sm outline-none transition"
          :class="error
            ? 'border-red-400 focus:ring-2 focus:ring-red-100'
            : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
          @input="onCustomInput(($event.target as HTMLInputElement).value)"
        />
      </div>
      <p v-if="error" class="text-red-500 text-xs">{{ error }}</p>
    </div>

    <!-- Nominal selected preview -->
    <div v-if="store.amount >= 1000" class="bg-amber-50 rounded-xl px-4 py-2.5 flex items-center justify-between border border-amber-100">
      <span class="text-xs text-amber-600 font-medium">Nominal dipilih</span>
      <span class="text-sm font-bold text-amber-600">{{ formatRupiah(store.amount) }}</span>
    </div>

    <button
      class="w-full py-3 rounded-xl font-bold text-sm transition-all flex items-center justify-center gap-2"
      :class="isValid
        ? 'bg-amber-500 hover:bg-amber-600 active:scale-95 text-white shadow-md shadow-amber-200'
        : 'bg-slate-100 text-slate-400 cursor-not-allowed'"
      :disabled="!isValid"
      @click="handleNext"
    >
      Lanjutkan
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
      </svg>
    </button>
  </div>
</template>

<script setup lang="ts">
import { useDonationStore } from '~/stores/donation'
import { formatRupiah } from '~/utils/formatters'

const PRESETS = [10_000, 25_000, 50_000, 100_000, 250_000, 500_000] as const
const MIN_AMOUNT = 1_000

const emit = defineEmits<{ next: [] }>()
const store = useDonationStore()

const customInput = ref(
  store.amount > 0 && !PRESETS.includes(store.amount as any) ? String(store.amount) : ''
)
const error = ref('')

const isValid = computed(() => store.amount >= MIN_AMOUNT)

function selectPreset(amount: number) {
  store.setAmount(amount)
  customInput.value = ''
  error.value = ''
}

function onCustomInput(val: string) {
  const num = parseInt(val, 10)
  customInput.value = val
  if (isNaN(num) || num <= 0) {
    store.setAmount(0)
    error.value = val ? 'Masukkan nominal yang valid' : ''
    return
  }
  if (num < MIN_AMOUNT) {
    store.setAmount(num)
    error.value = 'Minimal donasi Rp 1.000'
    return
  }
  store.setAmount(num)
  error.value = ''
}

function handleNext() {
  if (!isValid.value) return
  emit('next')
}
</script>