<template>
  <div class="space-y-4">
    <div class="flex items-center gap-2">
      <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
      <h2 class="text-sm font-bold text-slate-700">Opsi Donasi</h2>
    </div>

    <!-- Cover fee toggle -->
    <div
      class="flex items-start gap-3 p-4 rounded-2xl border transition-colors cursor-pointer"
      :class="store.coverFee ? 'border-amber-200 bg-amber-50' : 'border-slate-100 bg-white'"
      @click="store.coverFee = !store.coverFee"
    >
      <!-- Toggle switch -->
      <div
        class="relative w-10 h-5 rounded-full transition-colors duration-200 shrink-0 mt-0.5"
        :class="store.coverFee ? 'bg-amber-500' : 'bg-slate-200'"
      >
        <div
          class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform duration-200"
          :class="store.coverFee ? 'translate-x-5' : 'translate-x-0'"
        ></div>
      </div>
      <div class="flex-1">
        <p class="text-sm font-semibold text-slate-700">Tutup biaya admin (5%)</p>
        <p class="text-xs text-slate-400 mt-0.5">
          {{ store.coverFee
            ? `Biaya admin ${formatRupiah(store.feeAmount)} ditambahkan ke total`
            : 'Bantu yayasan dengan menanggung biaya admin'
          }}
        </p>
      </div>
    </div>

    <!-- Anonim toggle -->
    <div
      class="flex items-start gap-3 p-4 rounded-2xl border transition-colors cursor-pointer"
      :class="store.isAnonymous ? 'border-amber-200 bg-amber-50' : 'border-slate-100 bg-white'"
      @click="store.isAnonymous = !store.isAnonymous"
    >
      <div
        class="relative w-10 h-5 rounded-full transition-colors duration-200 shrink-0 mt-0.5"
        :class="store.isAnonymous ? 'bg-amber-500' : 'bg-slate-200'"
      >
        <div
          class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform duration-200"
          :class="store.isAnonymous ? 'translate-x-5' : 'translate-x-0'"
        ></div>
      </div>
      <div class="flex-1">
        <p class="text-sm font-semibold text-slate-700">Donasi sebagai Teman Baik</p>
        <p class="text-xs text-slate-400 mt-0.5">Nama kamu tidak akan ditampilkan publik</p>
      </div>
    </div>

    <!-- Doa / Pesan -->
    <div class="space-y-1">
      <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">
        Doa / Pesan <span class="normal-case font-normal text-slate-400">(opsional)</span>
      </label>
      <textarea
        v-model="store.message"
        rows="3"
        placeholder="Semoga cepat terkumpul..."
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm outline-none resize-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition"
      ></textarea>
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
import { formatRupiah } from '~/utils/formatters'

const emit = defineEmits<{ next: [] }>()
const store = useDonationStore()
</script>