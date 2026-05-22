<template>
  <section class="px-4 py-4">
    <!-- ===== CARD ===== -->
    <div
      class="bg-white rounded-2xl p-5"
      style="border: 1px solid #e5e7eb; box-shadow: 0 1px 4px rgba(0,0,0,0.08);"
    >
      <!-- Title -->
      <div class="flex items-center gap-2 mb-4">
        <div class="w-1 h-5 bg-amber-500 rounded-full"></div>
        <h2 class="text-sm font-bold text-slate-800">Donasi Langsung</h2>
      </div>

      <!-- Pills -->
      <div class="grid grid-cols-4 gap-2">
        <button
          v-for="pill in pillOptions"
          :key="pill.key"
          type="button"
          class="px-2 py-2 rounded-full text-xs font-semibold border transition-all duration-150"
          :class="selectedPill === pill.key
            ? 'bg-amber-500 text-white border-amber-500 shadow-sm'
            : 'bg-white text-slate-600 border-slate-200 hover:border-amber-400'"
          @click="openSheet(pill.key)"
        >
          {{ pill.label }}
        </button>
      </div>
    </div>

    <!-- ===== BOTTOM SHEET ===== -->
    <Transition name="sheet">
      <div
        v-if="showSheet"
        class="fixed inset-0 bg-black/50 z-50 flex items-end justify-center"
        @click.self="closeSheet"
      >
        <div
          class="sheet-panel bg-white w-full max-w-md rounded-t-2xl p-5 max-h-[90vh] overflow-y-auto space-y-3 text-sm"
          @click.stop
        >
          <!-- Drag handle -->
          <div class="w-10 h-1 bg-slate-200 rounded-full mx-auto mb-3"></div>

          <div class="flex items-center gap-2 mb-2">
            <div class="w-1 h-5 bg-amber-500 rounded-full"></div>
            <h3 class="text-base font-bold text-slate-800">Donasi Langsung</h3>
          </div>

          <!-- Nominal pills inside sheet (for switching) -->
          <div class="grid grid-cols-4 gap-2">
            <button
              v-for="pill in pillOptions"
              :key="pill.key"
              type="button"
              class="px-2 py-2 rounded-full text-xs font-semibold border transition-all duration-150"
              :class="selectedPill === pill.key
                ? 'bg-amber-500 text-white border-amber-500 shadow-sm'
                : 'bg-white text-slate-600 border-slate-200 hover:border-amber-400'"
              @click="choosePill(pill.key)"
            >
              {{ pill.label }}
            </button>
          </div>

          <!-- Custom amount input (only when Custom selected) -->
          <div
            v-if="selectedPill === 'custom'"
            class="flex rounded-xl overflow-hidden border transition-all"
            :class="errors.amount ? 'border-red-400' : 'border-slate-200 focus-within:border-amber-400 focus-within:ring-2 focus-within:ring-amber-100'"
          >
            <input
              ref="amountInputRef"
              v-model="displayAmount"
              type="text"
              inputmode="numeric"
              class="flex-1 px-3 py-2.5 outline-none bg-white text-sm font-medium"
              placeholder="Masukkan nominal donasi"
              @input="onAmountInput"
            />
          </div>
          <p v-if="errors.amount" class="text-red-500 text-xs !mt-1">{{ errors.amount }}</p>

          <!-- Name + anonymous -->
          <div class="flex items-start gap-2 !mt-2">
            <div class="flex-1">
              <input
                v-model="name"
                :disabled="isAnonymous"
                type="text"
                placeholder="Nama lengkap"
                class="w-full border rounded-xl px-3 py-2.5 outline-none text-sm disabled:bg-slate-50 disabled:text-slate-400 transition"
                :class="errors.name ? 'border-red-400' : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
              />
            </div>

            <label class="flex-none flex flex-col items-center gap-1 cursor-pointer select-none pt-1">
              <div
                class="relative w-10 h-5 rounded-full transition-colors duration-200"
                :class="isAnonymous ? 'bg-amber-500' : 'bg-slate-200'"
              >
                <input type="checkbox" v-model="isAnonymous" class="sr-only" />
                <div
                  class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform duration-200"
                  :class="isAnonymous ? 'translate-x-5' : 'translate-x-0'"
                ></div>
              </div>
              <span class="text-[10px] text-slate-500 text-center leading-tight">Teman<br/>Baik</span>
            </label>
          </div>
          <p v-if="errors.name" class="text-red-500 text-xs !mt-1">{{ errors.name }}</p>

          <!-- WhatsApp -->
          <div class="relative !mt-2">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-slate-400">
              <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.562 4.14 1.54 5.877L.057 23.804a.5.5 0 0 0 .61.637l6.196-1.62A11.953 11.953 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.896 0-3.67-.516-5.19-1.413l-.37-.22-3.836 1.004 1.02-3.72-.242-.384A9.955 9.955 0 0 1 2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
              </svg>
            </span>
            <input
              v-model="phone"
              type="tel"
              placeholder="Nomor WhatsApp"
              class="w-full border rounded-xl pl-9 pr-3 py-2.5 outline-none text-sm transition"
              :class="errors.phone ? 'border-red-400' : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
            />
          </div>
          <p v-if="errors.phone" class="text-red-500 text-xs !mt-1">{{ errors.phone }}</p>

          <!-- Prayer -->
          <textarea
            v-model="prayer"
            rows="2"
            placeholder="Tulis doa untuk campaign ini (opsional)..."
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 outline-none resize-none text-sm transition focus:border-amber-400 focus:ring-2 focus:ring-amber-100 !mt-2"
          ></textarea>

          <!-- Submit -->
          <button
            class="w-full py-3 rounded-xl font-bold text-sm transition-all duration-200 !mt-1 flex items-center justify-center gap-2"
            :class="canDonate
              ? 'bg-amber-500 hover:bg-amber-600 active:scale-95 text-white shadow-md shadow-amber-200'
              : 'bg-slate-100 text-slate-400 cursor-not-allowed'"
            :disabled="!canDonate"
            @click="handleDonate"
          >
            <svg v-if="canDonate" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            Donasi Sekarang
          </button>

          <p v-if="!canDonate" class="text-center text-[11px] text-slate-400 !mt-1">
            Lengkapi nominal dan nomor WhatsApp untuk melanjutkan
          </p>
        </div>
      </div>
    </Transition>
  </section>
</template>

<script setup lang="ts">
import { formatRupiah } from '~/utils/formatters'

type PillKey = '5000' | '10000' | '20000' | 'custom'

const pillOptions: { key: PillKey; label: string; amount: number }[] = [
  { key: '5000',   label: 'Rp 5.000',  amount: 5_000 },
  { key: '10000',  label: 'Rp 10.000', amount: 10_000 },
  { key: '20000',  label: 'Rp 20.000', amount: 20_000 },
  { key: 'custom', label: 'Custom',    amount: 0 },
]

const showSheet = ref(false)
const selectedPill = ref<PillKey | null>(null)
const amount = ref<number>(0)
const displayAmount = ref('')
const name = ref('')
const isAnonymous = ref(false)
const phone = ref('')
const prayer = ref('')
const amountInputRef = ref<HTMLInputElement | null>(null)
const store = useDonationStore()

const errors = reactive({ amount: '', name: '', phone: '' })

const canDonate = computed(() => amount.value >= 1000 && phone.value.trim().length > 0)

function applyPill(key: PillKey) {
  selectedPill.value = key
  const pill = pillOptions.find(p => p.key === key)
  if (!pill) return
  if (pill.key === 'custom') {
    amount.value = 0
    displayAmount.value = ''
    nextTick(() => amountInputRef.value?.focus())
  } else {
    amount.value = pill.amount
    displayAmount.value = formatRupiah(pill.amount)
  }
}

function openSheet(key: PillKey) {
  applyPill(key)
  showSheet.value = true
}

function closeSheet() {
  showSheet.value = false
}

function choosePill(key: PillKey) {
  applyPill(key)
}

function onAmountInput(e: Event) {
  const raw = (e.target as HTMLInputElement).value.replace(/\D/g, '')
  const num = parseInt(raw)
  amount.value = isNaN(num) ? 0 : num
  displayAmount.value = raw ? formatRupiah(num) : ''
}

function handleDonate() {
  errors.amount = ''
  errors.name = ''
  errors.phone = ''

  let valid = true

  if (!amount.value || amount.value < 1000) {
    errors.amount = 'Minimal donasi Rp 1.000'
    valid = false
  }
  if (!isAnonymous.value && !name.value.trim()) {
    errors.name = 'Nama wajib diisi atau centang Teman Baik'
    valid = false
  }
  if (!phone.value.trim()) {
    errors.phone = 'Nomor WhatsApp wajib diisi'
    valid = false
  }

  if (!valid) return

  store.setAmount(amount.value)
  store.donorName = isAnonymous.value ? 'Teman Baik' : name.value
  store.donorPhone = phone.value
  store.donorPrayer = prayer.value

  navigateTo('/donasi')
}
</script>

<style scoped>
/* Bottom sheet slide-up animation */
.sheet-enter-active,
.sheet-leave-active {
  transition: opacity 0.25s ease;
}
.sheet-enter-active .sheet-panel,
.sheet-leave-active .sheet-panel {
  transition: transform 0.25s ease;
}
.sheet-enter-from,
.sheet-leave-to {
  opacity: 0;
}
.sheet-enter-from .sheet-panel,
.sheet-leave-to .sheet-panel {
  transform: translateY(100%);
}
</style>
