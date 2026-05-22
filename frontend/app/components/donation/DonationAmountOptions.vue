<template>
  <div class="space-y-4">

    <!-- ===== NOMINAL ===== -->
    <div class="flex items-center gap-2">
      <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
      <h2 class="text-sm font-bold text-slate-700">Nominal Donasi</h2>
    </div>

    <!-- Quick pick chips -->
    <div class="flex gap-2 flex-wrap">
      <button
        v-for="preset in PRESETS"
        :key="preset"
        type="button"
        class="px-3 py-1.5 rounded-full text-xs font-bold border transition-all duration-150 active:scale-95"
        :class="store.amount === preset
          ? 'bg-amber-500 text-white border-amber-500 shadow-sm shadow-amber-200'
          : 'bg-white text-slate-600 border-slate-200 hover:border-amber-400'"
        @click="selectPreset(preset)"
      >
        {{ formatRupiah(preset) }}
      </button>
    </div>

    <!-- Currency input -->
    <div
      class="flex rounded-xl overflow-hidden border transition-all"
      :class="amountError
        ? 'border-red-400 ring-2 ring-red-100'
        : 'border-slate-200 focus-within:border-amber-400 focus-within:ring-2 focus-within:ring-amber-100'"
    >
      <input
        v-model="displayAmount"
        type="text"
        inputmode="numeric"
        placeholder="Rp 10.000"
        class="flex-1 px-3 py-2.5 outline-none bg-white text-sm font-medium"
        @input="onAmountInput"
      />
      <div class="w-px bg-slate-200"></div>
      <button
        type="button"
        class="px-3 py-2 bg-slate-50 hover:bg-slate-100 text-slate-600 text-xs font-medium flex items-center gap-1 transition shrink-0"
        @click="showModal = true"
      >
        Nominal Lain
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>
    </div>
    <p v-if="amountError" class="text-red-500 text-xs !mt-1">{{ amountError }}</p>

    <!-- ===== OPSI DONASI ===== -->
    <div class="flex items-center gap-2 pt-1">
      <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
      <h2 class="text-sm font-bold text-slate-700">Opsi Donasi</h2>
    </div>

    <!-- Cover fee — hanya tampil jika metode online (midtrans) aktif -->
    <div
      v-if="midtransEnabled"
      class="flex items-start gap-3 p-4 rounded-2xl border transition-colors cursor-pointer"
      :class="store.coverFee ? 'border-amber-200 bg-amber-50' : 'border-slate-100 bg-white'"
      @click="store.coverFee = !store.coverFee"
    >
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

    <!-- Anonim -->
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

    <!-- Lanjutkan -->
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

    <!-- ===== MODAL NOMINAL LAIN ===== -->
    <Transition name="fade">
      <div v-if="showModal" class="fixed inset-0 bg-black/50 z-50 flex items-end justify-center">
        <div class="bg-white w-full max-w-md rounded-t-2xl p-5 max-h-[80vh] overflow-y-auto">
          <div class="w-10 h-1 bg-slate-200 rounded-full mx-auto mb-4"></div>
          <div class="flex justify-between items-center mb-5">
            <h3 class="text-base font-bold text-slate-800">Pilih Nominal Donasi</h3>
            <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <div v-for="(group, label) in nominalGroups" :key="label" class="mb-5">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">{{ label }}</h4>
            <div class="grid grid-cols-2 gap-2">
              <button
                v-for="n in group"
                :key="n"
                type="button"
                class="py-3 px-4 rounded-xl border text-sm font-semibold transition-all duration-150"
                :class="store.amount === n
                  ? 'bg-amber-500 text-white border-amber-500 shadow-sm'
                  : 'bg-white text-slate-700 border-slate-200 hover:border-amber-300'"
                @click="selectPreset(n); showModal = false"
              >
                {{ formatRupiah(n) }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>

  </div>
</template>

<script setup lang="ts">
import { useDonationStore } from '~/stores/donation'
import { formatRupiah } from '~/utils/formatters'

const emit = defineEmits<{ next: [] }>()
const store = useDonationStore()
const api = useApiClient()

const MIN_AMOUNT = 1_000
const PRESETS = [10_000, 25_000, 50_000, 100_000, 250_000, 500_000] as const

const nominalGroups: Record<string, number[]> = {
  'Puluhan Ribu': [10_000, 25_000, 50_000, 75_000],
  'Ratusan Ribu': [100_000, 250_000, 500_000, 750_000],
  'Jutaan': [1_000_000, 2_000_000, 3_000_000, 4_000_000],
}

const midtransEnabled = computed(() => store.paymentMethod == 'midtrans' )

// ── Amount state ──
const showModal = ref(false)
const amountError = ref('')

const displayAmount = ref(
  store.amount >= MIN_AMOUNT ? formatRupiah(store.amount) : ''
)

const isValid = computed(() => store.amount >= MIN_AMOUNT)

function onAmountInput(e: Event) {
  const raw = (e.target as HTMLInputElement).value.replace(/\D/g, '')
  const num = parseInt(raw, 10)

  if (!raw) {
    store.setAmount(0)
    displayAmount.value = ''
    amountError.value = ''
    return
  }

  if (isNaN(num) || num <= 0) {
    store.setAmount(0)
    amountError.value = 'Masukkan nominal yang valid'
    return
  }

  store.setAmount(num)
  displayAmount.value = formatRupiah(num)
  amountError.value = num < MIN_AMOUNT ? 'Minimal donasi Rp 1.000' : ''
}

function selectPreset(amount: number) {
  store.setAmount(amount)
  displayAmount.value = formatRupiah(amount)
  amountError.value = ''
}

function handleNext() {
  if (!isValid.value) {
    amountError.value = 'Masukkan nominal donasi terlebih dahulu'
    return
  }
  emit('next')
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>