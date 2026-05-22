<template>
  <div class="bg-slate-50 min-h-screen pb-24">
    <LayoutBackHeader title="Riwayat Donasi" />

    <div class="p-4 space-y-3">

      <!-- ===== SKELETON ===== -->
      <template v-if="loading && items.length === 0">
        <div v-for="i in 3" :key="i" class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 animate-pulse space-y-2">
          <div class="h-3.5 bg-slate-200 rounded w-3/4"></div>
          <div class="h-3 bg-slate-200 rounded w-2/5"></div>
          <div class="flex items-center justify-between mt-3">
            <div class="h-4 bg-slate-200 rounded w-1/3"></div>
            <div class="h-6 bg-slate-200 rounded-full w-20"></div>
          </div>
        </div>
      </template>

      <!-- ===== LIST ===== -->
      <template v-else-if="items.length > 0">
        <NuxtLink
          v-for="donation in items"
          :key="donation.id"
          :to="`/payment/status/${donation.id}`"
          class="block bg-white rounded-2xl shadow-sm border border-slate-100 p-4 hover:shadow-md transition-shadow duration-200"
        >
          <!-- Campaign title -->
          <h3 class="text-sm font-semibold text-slate-800 line-clamp-1">
            {{ donation.campaign.title }}
          </h3>

          <!-- Date -->
          <p class="text-xs text-slate-400 mt-1 flex items-center gap-1">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            {{ formatDate(donation.created_at) }}
          </p>

          <!-- Amount + Status -->
          <div class="flex items-center justify-between mt-3 pt-3 border-t border-slate-50">
            <span class="text-sm font-bold text-amber-600">
              {{ formatRupiah(donation.total_amount) }}
            </span>

            <!-- ✅ Status badge inline tanpa UiBadge -->
            <span
              class="text-[11px] font-bold px-3 py-1 rounded-full"
              :class="statusClass[donation.payment_status]"
            >
              {{ statusLabel[donation.payment_status] }}
            </span>
          </div>
        </NuxtLink>

        <!-- Load More -->
        <div v-if="hasMore" class="pt-1">
          <button
            class="w-full py-3 rounded-xl border-2 border-dashed border-amber-200 text-amber-600 text-sm font-semibold hover:bg-amber-50 transition flex items-center justify-center gap-2 disabled:opacity-50"
            :disabled="loading"
            @click="loadMore"
          >
            <svg v-if="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            {{ loading ? 'Memuat...' : 'Muat Lebih Banyak' }}
          </button>
        </div>
      </template>

      <!-- ===== EMPTY ===== -->
      <div v-else class="flex flex-col items-center justify-center py-16 text-center">
        <div class="w-16 h-16 rounded-2xl bg-amber-50 flex items-center justify-center mb-4">
          <svg class="w-8 h-8 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-500">Belum ada donasi</p>
        <p class="text-xs text-slate-400 mt-1">Donasi pertamamu akan muncul di sini</p>
        <NuxtLink
          to="/campaign"
          class="mt-4 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl transition active:scale-95"
        >
          Lihat Campaign
        </NuxtLink>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import type { Donation, PaginationMeta } from '~/types/api'
import { formatRupiah, formatDate } from '~/utils/formatters'

definePageMeta({ middleware: ['auth'] })
const settingsStore = useSettingsStore()
useHead({ title: `${settingsStore.data?.site_name || 'Yayasan Kita'} — Riwayat Donasi` })

const api = useApiClient()

const statusClass: Record<string, string> = {
  pending: 'bg-amber-50 text-amber-600',
  paid: 'bg-green-50 text-green-600',
  failed: 'bg-red-50 text-red-500',
  expired: 'bg-slate-100 text-slate-400',
}

const statusLabel: Record<string, string> = {
  pending: 'Menunggu',
  paid: 'Berhasil',
  failed: 'Gagal',
  expired: 'Kedaluwarsa',
}

const { items, loading, hasMore, loadMore } = usePagination<Donation>(async (page) => {
  const res = await api.get<Donation[]>('/donations/my', { page })
  return { data: res.data, meta: res.meta as PaginationMeta }
})

onMounted(() => loadMore())
</script>