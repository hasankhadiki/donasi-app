<template>
  <div class="space-y-4">
    <div class="flex items-center gap-2">
      <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
      <h2 class="text-sm font-bold text-slate-700">Ringkasan Donasi</h2>
    </div>

    <!-- Detail card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
      <div class="divide-y divide-slate-50">

        <!-- Campaign -->
        <div class="flex justify-between items-start px-4 py-3 text-sm">
          <span class="text-slate-400 shrink-0">Campaign</span>
          <span class="font-medium text-slate-700 text-right ml-4 line-clamp-2 max-w-[60%]">
            {{ store.campaign?.title ?? '-' }}
          </span>
        </div>

        <!-- Donatur -->
        <div class="flex justify-between px-4 py-3 text-sm">
          <span class="text-slate-400">Donatur</span>
          <span class="font-medium text-slate-700 flex items-center gap-1.5">
            <span v-if="store.isAnonymous" class="text-xs bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full font-semibold">Teman Baik</span>
            <span v-else>{{ donorDisplayName }}</span>
          </span>
        </div>

        <!-- Metode -->
        <div class="flex justify-between px-4 py-3 text-sm">
          <span class="text-slate-400">Metode</span>
          <span class="font-medium text-slate-700 flex items-center gap-1.5">
            <span
              class="w-2 h-2 rounded-full"
              :class="store.paymentMethod === 'midtrans' ? 'bg-blue-400' : 'bg-amber-400'"
            ></span>
            {{ methodLabel }}
          </span>
        </div>

        <!-- Nominal -->
        <div class="flex justify-between px-4 py-3 text-sm">
          <span class="text-slate-400">Nominal Donasi</span>
          <span class="font-medium text-slate-700">{{ formatRupiah(store.amount) }}</span>
        </div>

        <!-- Biaya admin -->
        <div v-if="store.coverFee" class="flex justify-between px-4 py-3 text-sm">
          <span class="text-slate-400">Biaya Admin (5%)</span>
          <span class="font-medium text-slate-700">{{ formatRupiah(store.feeAmount) }}</span>
        </div>

        <!-- Total -->
        <div class="flex justify-between items-center px-4 py-4 bg-amber-50">
          <span class="text-sm font-bold text-slate-800">Total Pembayaran</span>
          <span class="text-lg font-bold text-amber-600">{{ formatRupiah(store.totalAmount) }}</span>
        </div>

      </div>
    </div>

    <!-- Pesan / Doa -->
    <div v-if="store.message" class="bg-white rounded-2xl border border-slate-100 px-4 py-3">
      <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide mb-1.5">Doa / Pesan</p>
      <p class="text-sm text-slate-600 italic leading-relaxed">"{{ store.message }}"</p>
    </div>

    <!-- Submit -->
    <button
      class="w-full py-3 rounded-xl font-bold text-sm transition-all flex items-center justify-center gap-2"
      :class="!loading
        ? 'bg-amber-500 hover:bg-amber-600 active:scale-95 text-white shadow-md shadow-amber-200'
        : 'bg-amber-400 text-white cursor-not-allowed'"
      :disabled="loading"
      @click="emit('submit')"
    >
      <svg v-if="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
      </svg>
      <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
      </svg>
      {{ loading ? 'Memproses...' : 'Bayar Sekarang' }}
    </button>

  </div>
</template>

<script setup lang="ts">
import { useDonationStore } from '~/stores/donation'
import { useAuthStore } from '~/stores/auth'
import { formatRupiah } from '~/utils/formatters'

defineProps<{ loading?: boolean }>()
const emit = defineEmits<{ submit: [] }>()


const store = useDonationStore()
const authStore = useAuthStore()

console.log("Current payment method in store:", store.paymentMethod)

const donorDisplayName = computed(() =>
  store.isGuest ? store.donorName : authStore.user?.name ?? ''
)

const methodLabel = computed(() =>
  store.paymentMethod === 'midtrans' ? 'Midtrans (Online)' : 'Transfer Manual'
)
</script>