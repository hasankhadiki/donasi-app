<template>
  <div class="space-y-4">
    <div class="flex items-center gap-2">
      <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
      <h2 class="text-sm font-bold text-slate-700">Metode Pembayaran</h2>
    </div>

    <div class="space-y-2">
      <button
        v-for="method in METHODS"
        :key="method.value"
        class="w-full flex items-center gap-3 rounded-2xl border p-4 text-left transition-all duration-150 active:scale-[0.98]"
        :class="store.paymentMethod === method.value
          ? 'border-amber-400 bg-amber-50 shadow-sm shadow-amber-100'
          : 'border-slate-100 bg-white hover:border-amber-200'"
        @click="store.setMethod(method.value)"
      >
        <!-- Icon -->
        <div
          class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
          :class="method.iconBg"
        >
          <svg class="h-5 w-5" :class="method.iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="method.icon"/>
          </svg>
        </div>

        <!-- Label & description -->
        <div class="flex-1 min-w-0">
          <p class="text-sm font-bold text-slate-800">{{ method.label }}</p>
          <p class="text-xs text-slate-400 mt-0.5">{{ method.description }}</p>
        </div>

        <!-- Radio indicator -->
        <div
          class="h-5 w-5 shrink-0 rounded-full border-2 flex items-center justify-center transition-colors"
          :class="store.paymentMethod === method.value
            ? 'border-amber-500 bg-amber-500'
            : 'border-slate-300'"
        >
          <svg
            v-if="store.paymentMethod === method.value"
            class="h-3 w-3 text-white"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
          </svg>
        </div>
      </button>
    </div>

    <button
      class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 active:scale-95 text-white font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-md shadow-amber-200"
      @click="emit('next')"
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

const emit = defineEmits<{ next: [] }>()
const store = useDonationStore()

const METHODS = [
  {
    value: 'midtrans' as const,
    label: 'Midtrans (Online)',
    description: 'QRIS, e-Wallet, Virtual Account, Kartu Kredit',
    icon: 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
    iconBg: 'bg-blue-50',
    iconColor: 'text-blue-500',
  },
  {
    value: 'manual_transfer' as const,
    label: 'Transfer Manual',
    description: 'Transfer ke rekening bank lalu upload bukti',
    icon: 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z',
    iconBg: 'bg-emerald-50',
    iconColor: 'text-emerald-500',
  },
] as const
</script>