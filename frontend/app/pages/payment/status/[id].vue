<template>
  <div class="bg-slate-50 min-h-screen">
    <LayoutBackHeader title="Status Pembayaran" />

    <!-- ===== LOADING ===== -->
    <div v-if="!donation" class="flex flex-col items-center justify-center py-24 gap-3">
      <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center">
        <svg class="w-7 h-7 animate-spin text-amber-500" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
        </svg>
      </div>
      <p class="text-sm text-slate-400 font-medium">Memuat status pembayaran...</p>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div v-else class="px-4 py-6 space-y-4">

      <!-- ===== STATUS CARD ===== -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col items-center text-center space-y-3">

        <!-- Icon -->
        <div
          class="w-20 h-20 rounded-2xl flex items-center justify-center"
          :class="statusConfig.bgColor"
        >
          <!-- Pending midtrans: spinning amber -->
          <svg
            v-if="donation.payment_status === 'pending' && donation.payment_method !== 'manual_transfer'"
            class="h-10 w-10 animate-spin text-amber-500"
            fill="none" viewBox="0 0 24 24"
          >
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>

          <!-- Verifying manual transfer: spinning blue -->
          <svg
            v-else-if="donation.payment_status === 'pending' && donation.payment_method === 'manual_transfer'"
            class="h-10 w-10 animate-spin text-blue-500"
            fill="none" viewBox="0 0 24 24"
          >
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
          </svg>

          <!-- Paid: centang hijau -->
          <svg
            v-else-if="donation.payment_status === 'paid'"
            class="h-10 w-10 text-emerald-500"
            fill="none" stroke="currentColor" viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
          </svg>

          <!-- Failed: silang merah -->
          <svg
            v-else-if="donation.payment_status === 'failed'"
            class="h-10 w-10 text-red-500"
            fill="none" stroke="currentColor" viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
          </svg>

          <!-- Expired: jam -->
          <svg
            v-else
            class="h-10 w-10 text-slate-400"
            fill="none" stroke="currentColor" viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>

        <div>
          <h2 class="text-lg font-bold" :class="statusConfig.textColor">
            {{ statusConfig.label }}
          </h2>
          <p class="text-sm text-slate-500 mt-1 leading-relaxed max-w-xs">
            {{ statusConfig.description }}
          </p>
        </div>

        <!-- Nominal highlight untuk paid -->
        <div v-if="donation.payment_status === 'paid'" class="bg-emerald-50 rounded-xl px-6 py-3 w-full">
          <p class="text-xs text-emerald-600 font-medium">Total Donasi</p>
          <p class="text-xl font-bold text-emerald-600 mt-0.5">{{ formatRupiah(donation.total_amount) }}</p>
        </div>

      </div>

      <!-- ===== DETAIL CARD ===== -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-4 pt-4 pb-1">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
            <h3 class="text-sm font-bold text-slate-700">Detail Transaksi</h3>
          </div>
        </div>

        <div class="divide-y divide-slate-50">
          <!-- Campaign -->
          <div v-if="donation.campaign" class="flex justify-between items-start px-4 py-3 text-sm">
            <span class="text-slate-400 shrink-0">Campaign</span>
            <span class="font-medium text-slate-700 text-right ml-4 line-clamp-2">{{ donation.campaign.title }}</span>
          </div>

          <!-- Nominal (jika bukan paid — sudah ada highlight di atas) -->
          <div v-if="donation.payment_status !== 'paid'" class="flex justify-between px-4 py-3 text-sm">
            <span class="text-slate-400">Nominal</span>
            <span class="font-bold text-amber-600">{{ formatRupiah(donation.total_amount) }}</span>
          </div>

          <!-- Metode -->
          <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-slate-400">Metode</span>
            <span class="font-medium text-slate-700 flex items-center gap-1.5">
              <span
                class="w-2 h-2 rounded-full"
                :class="donation.payment_method === 'midtrans' ? 'bg-blue-400' : 'bg-amber-400'"
              ></span>
              {{ methodLabel }}
            </span>
          </div>

          <!-- Tanggal -->
          <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-slate-400">Tanggal</span>
            <span class="font-medium text-slate-700">{{ formatDate(donation.created_at) }}</span>
          </div>

          <!-- Status badge -->
          <div class="flex justify-between items-center px-4 py-3 text-sm">
            <span class="text-slate-400">Status</span>
            <span
              class="text-[11px] font-bold px-3 py-1 rounded-full"
              :class="statusBadgeClass"
            >
              {{ statusConfig.label }}
            </span>
          </div>
        </div>
      </div>

      <!-- ===== ACTIONS ===== -->
      <div class="space-y-2 pt-1">

        <!-- Kembali ke campaign / beranda -->
        <button
          class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 active:scale-95 text-white font-bold text-sm transition-all flex items-center justify-center gap-2"
          @click="navigateTo(backUrl)"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
          </svg>
          Kembali ke {{ donation.campaign ? 'Campaign' : 'Beranda' }}
        </button>

        <!-- Lihat riwayat -->
        <button
          v-if="authStore.isLoggedIn"
          class="w-full py-3 rounded-xl border-2 border-slate-200 text-slate-600 font-semibold text-sm hover:bg-slate-50 transition"
          @click="navigateTo('/akun/donasi')"
        >
          Lihat Riwayat Donasi
        </button>

      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import type { Donation, ApiResponse } from '~/types/api'
import { useAuthStore } from '~/stores/auth'
import { formatRupiah, formatDate } from '~/utils/formatters'

definePageMeta({ layout: 'blank' })

const { $api } = useNuxtApp()
const route = useRoute()
const authStore = useAuthStore()

const donationId = route.params.id as string

const STATUS_MAP = {
  pending: {
    label: 'Menunggu Pembayaran',
    description: 'Silakan selesaikan pembayaran kamu.',
    bgColor: 'bg-amber-50',
    textColor: 'text-amber-600',
    badgeClass: 'bg-amber-50 text-amber-600',
  },
  verifying: {
    label: 'Menunggu Verifikasi',
    description: 'Bukti transfer kamu sedang diperiksa admin. Biasanya memakan waktu 1x24 jam.',
    bgColor: 'bg-blue-50',
    textColor: 'text-blue-600',
    badgeClass: 'bg-blue-50 text-blue-600',
  },
  paid: {
    label: 'Pembayaran Berhasil',
    description: 'Terima kasih atas donasi kamu. Semoga menjadi berkah. 🤲',
    bgColor: 'bg-emerald-50',
    textColor: 'text-emerald-600',
    badgeClass: 'bg-emerald-50 text-emerald-600',
  },
  failed: {
    label: 'Pembayaran Gagal',
    description: 'Pembayaran tidak berhasil. Silakan coba kembali.',
    bgColor: 'bg-red-50',
    textColor: 'text-red-500',
    badgeClass: 'bg-red-50 text-red-500',
  },
  expired: {
    label: 'Pembayaran Kedaluwarsa',
    description: 'Waktu pembayaran telah habis. Silakan buat donasi baru.',
    bgColor: 'bg-slate-100',
    textColor: 'text-slate-500',
    badgeClass: 'bg-slate-100 text-slate-500',
  },
} as const

const { data: pollingData, start } = usePolling<Donation>(
  async () => {
    const res = await $api<ApiResponse<Donation>>(`/donations/${donationId}`)
    return res.data
  },
  {
    interval: 5000,
    maxAttempts: 60,
    shouldStop: (d) => d.payment_status !== 'pending',
  }
)

const donation = computed(() => pollingData.value)

const statusConfig = computed(() => {
  if (!donation.value) return STATUS_MAP.pending
  if (
    donation.value.payment_method === 'manual_transfer' &&
    donation.value.payment_status === 'pending'
  ) return STATUS_MAP.verifying
  return STATUS_MAP[donation.value.payment_status as keyof typeof STATUS_MAP] ?? STATUS_MAP.pending
})

const statusBadgeClass = computed(() => statusConfig.value.badgeClass)

const methodLabel = computed(() =>
  donation.value?.payment_method === 'midtrans' ? 'Midtrans (Online)' : 'Transfer Manual'
)

const backUrl = computed(() => {
  const slug = donation.value?.campaign?.slug
  return slug ? `/campaign/${slug}` : '/'
})

onMounted(() => start())
</script>