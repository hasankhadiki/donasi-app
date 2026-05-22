<template>
  <div class="bg-slate-50 min-h-screen pb-10">
    <LayoutBackHeader title="Transfer Manual" />

    <!-- ===== LOADING ===== -->
    <div v-if="loading" class="flex flex-col items-center justify-center py-24 gap-3">
      <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center">
        <svg class="w-7 h-7 animate-spin text-amber-500" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
        </svg>
      </div>
      <p class="text-sm text-slate-400 font-medium">Memuat informasi pembayaran...</p>
    </div>

    <!-- ===== CONTENT ===== -->
    <div v-else-if="donation" class="px-4 py-5 space-y-4">

      <!-- ===== INFO REKENING ===== -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-4 pt-4 pb-1">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
            <h3 class="text-sm font-bold text-slate-700">Transfer ke Rekening</h3>
          </div>
        </div>

        <div class="px-4 pb-4">
          <!-- Bank name -->
          <p class="text-xs text-slate-400 mb-2">{{ bankName }}</p>

          <!-- Nomor rekening + salin -->
          <div class="flex items-center justify-between bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
            <div>
              <p class="text-xl font-bold text-slate-800 tracking-widest">{{ bankAccount }}</p>
              <p class="text-xs text-slate-400 mt-0.5">a.n. {{ bankHolder }}</p>
            </div>
            <button
              class="flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 active:scale-95 text-white text-xs font-bold px-3 py-2 rounded-xl transition-all"
              @click="copyText(bankAccount)"
            >
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
              </svg>
              Salin
            </button>
          </div>
        </div>
      </div>

      <!-- ===== DETAIL NOMINAL ===== -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-4 pt-4 pb-1">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
            <h3 class="text-sm font-bold text-slate-700">Rincian Transfer</h3>
          </div>
        </div>

        <div class="divide-y divide-slate-50">
          <!-- Nominal donasi -->
          <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-slate-400">Nominal Donasi</span>
            <span class="font-medium text-slate-700">{{ formatRupiah(donation.amount) }}</span>
          </div>

          <!-- Kode unik -->
          <div v-if="donation.unique_code" class="flex justify-between px-4 py-3 text-sm">
            <span class="text-slate-400">Kode Unik</span>
            <span class="font-bold text-amber-600">+ {{ donation.unique_code }}</span>
          </div>

          <!-- Total -->
          <div class="flex items-center justify-between px-4 py-3">
            <span class="text-sm font-bold text-slate-800">Total Transfer</span>
            <div class="flex items-center gap-2">
              <span class="text-base font-bold text-amber-600">{{ formatRupiah(donation.total_amount) }}</span>
              <button
                class="flex items-center gap-1 bg-amber-50 text-amber-600 text-[11px] font-bold px-2.5 py-1 rounded-lg hover:bg-amber-100 transition"
                @click="copyText(String(donation.total_amount))"
              >
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                Salin
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== PERINGATAN KODE UNIK ===== -->
      <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-xs text-amber-700 leading-relaxed">
          Pastikan transfer sesuai nominal di atas termasuk kode unik agar donasi terverifikasi otomatis.
        </p>
      </div>

      <!-- ===== UPLOAD BUKTI ===== -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 space-y-3">
        <div class="flex items-center gap-2 mb-1">
          <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
          <h3 class="text-sm font-bold text-slate-700">Upload Bukti Transfer</h3>
        </div>

        <!-- Preview gambar -->
        <div v-if="imageUpload.preview.value" class="rounded-xl overflow-hidden border border-slate-100">
          <img :src="imageUpload.preview.value" alt="Bukti Transfer" class="w-full object-cover max-h-64" />
        </div>

        <!-- Area upload / ganti foto -->
        <label class="block cursor-pointer">
          <div
            class="flex items-center justify-center gap-2 w-full py-3 rounded-xl border-2 border-dashed transition-colors"
            :class="imageUpload.file.value
              ? 'border-amber-300 bg-amber-50 text-amber-600'
              : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-amber-300 hover:text-amber-500'"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="text-sm font-semibold">
              {{ imageUpload.file.value ? 'Ganti Foto' : 'Pilih Foto Bukti Transfer' }}
            </span>
          </div>
          <input type="file" accept="image/jpeg,image/png" class="hidden" @change="imageUpload.selectFile" />
        </label>

        <p v-if="imageUpload.error.value" class="text-xs text-red-500">{{ imageUpload.error.value }}</p>

        <!-- Submit -->
        <button
          class="w-full py-3 rounded-xl font-bold text-sm transition-all flex items-center justify-center gap-2"
          :class="imageUpload.file.value
            ? 'bg-amber-500 hover:bg-amber-600 active:scale-95 text-white shadow-md shadow-amber-200'
            : 'bg-slate-100 text-slate-400 cursor-not-allowed'"
          :disabled="!imageUpload.file.value || imageUpload.loading.value"
          @click="handleUpload"
        >
          <svg v-if="imageUpload.loading.value" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>
          <svg v-else-if="imageUpload.file.value" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
          </svg>
          {{ imageUpload.loading.value ? 'Mengupload...' : 'Upload Bukti Transfer' }}
        </button>

      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import type { Donation, ApiResponse } from '~/types/api'
import { formatRupiah } from '~/utils/formatters'

const { $api } = useNuxtApp()

definePageMeta({ layout: 'blank' })

const route = useRoute()
const toast = useToast()
const imageUpload = useImageUpload()

const donationId = route.query.id as string
const donation = ref<Donation | null>(null)
const loading = ref(true)

const bankName = 'Bank Syariah Indonesia (BSI)'
const bankAccount = '7182736450'
const bankHolder = 'Yayasan Donasi Peduli'

function copyText(text: string) {
  navigator.clipboard.writeText(text)
  toast.success('Berhasil disalin')
}

async function handleUpload() {
  const result = await imageUpload.upload(`/donations/${donationId}/upload-proof`)
  if (result) {
    toast.success('Bukti transfer berhasil diupload')
    await navigateTo(`/payment/status/${donationId}`)
  }
}

onMounted(async () => {
  if (!donationId) {
    toast.error('ID donasi tidak valid')
    await navigateTo('/')
    return
  }

  try {
    const res = await $api<ApiResponse<Donation>>(`/donations/${donationId}`)
    donation.value = res.data
  } catch {
    toast.error('Donasi tidak ditemukan')
    await navigateTo('/')
  } finally {
    loading.value = false
  }
})
</script>