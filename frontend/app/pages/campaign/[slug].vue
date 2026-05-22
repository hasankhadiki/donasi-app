<template>
  <div class="bg-slate-50 min-h-screen">

    <!-- ===== LOADING STATE ===== -->
    <div v-if="pending" class="animate-pulse">
      <div class="aspect-video bg-slate-200"></div>
      <div class="px-4 py-4 space-y-3">
        <div class="h-4 bg-slate-200 rounded w-1/3"></div>
        <div class="h-6 bg-slate-200 rounded w-full"></div>
        <div class="h-6 bg-slate-200 rounded w-3/4"></div>
        <div class="h-20 bg-slate-200 rounded-2xl mt-4"></div>
        <div class="h-2 bg-slate-200 rounded-full mt-4"></div>
      </div>
    </div>

    <!-- ===== ERROR STATE ===== -->
    <div v-else-if="!campaign" class="flex flex-col items-center justify-center py-24 px-8 text-center">
      <div class="w-20 h-20 rounded-3xl bg-slate-100 flex items-center justify-center mb-5">
        <svg class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </div>
      <p class="text-base font-bold text-slate-600">Campaign tidak ditemukan</p>
      <p class="text-sm text-slate-400 mt-1 mb-5">Campaign yang kamu cari tidak ada atau sudah dihapus</p>
      <button
        class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition"
        @click="navigateTo('/campaign')"
      >
        Kembali ke Daftar
      </button>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div v-else>

      <!-- Banner Image -->
      <div v-viewer class="relative">
        <img
          v-if="campaign.thumbnail"
          :src="campaign.thumbnail"
          :alt="campaign.title"
          class="w-full aspect-video object-cover cursor-zoom-in"
        />
        <div v-else class="w-full aspect-video bg-amber-50 flex items-center justify-center">
          <svg class="w-14 h-14 text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
          </svg>
        </div>

        <!-- Gradient overlay bawah untuk judul -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none" />

        <!-- Badges di atas gambar -->
        <div class="absolute top-3 left-3 flex gap-2">
          <span
            v-if="campaign.is_urgent"
            class="inline-flex items-center gap-1 bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wide shadow"
          >
            <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
            Mendesak
          </span>
          <span
            v-if="campaign.category?.name || campaign.kategori"
            class="bg-white/90 text-amber-700 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wide"
          >
            {{ campaign.category?.name || campaign.kategori }}
          </span>
        </div>
      </div>

      <!-- ===== DETAIL BODY ===== -->
      <div class="px-4 pt-5 pb-32 space-y-5">

        <!-- Title & Author -->
        <div>
          <h1 class="text-lg font-bold text-slate-800 leading-snug">
            {{ campaign.title }}
          </h1>
          <p v-if="campaign.user?.name" class="text-xs text-slate-400 mt-1 flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            oleh {{ campaign.user.name }}
          </p>
        </div>

        <!-- ===== STATS CARD ===== -->
        <!-- ✅ PERBAIKAN: Stats dalam card dengan amber accent yang konsisten -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">

          <!-- Collected & Target -->
          <div class="flex items-end justify-between">
            <div>
              <p class="text-xl font-bold text-amber-600">{{ formatRupiah(campaign.collected_amount) }}</p>
              <p class="text-xs text-slate-400 mt-0.5">terkumpul dari {{ formatRupiah(campaign.target_amount) }}</p>
            </div>
            <div class="text-right">
              <p class="text-2xl font-bold text-slate-700">{{ progressPercent }}%</p>
              <p class="text-xs text-slate-400">tercapai</p>
            </div>
          </div>

          <!-- Progress Bar -->
          <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
            <div
              class="h-full bg-gradient-to-r from-amber-400 to-amber-500 rounded-full transition-all duration-700"
              :style="{ width: progressPercent + '%' }"
            />
          </div>

          <!-- Stats row -->
          <div class="grid grid-cols-3 divide-x divide-slate-100 pt-1">
            <div class="text-center pr-2">
              <p class="text-sm font-bold text-slate-700">{{ campaign.donor_count ?? 0 }}</p>
              <p class="text-[10px] text-slate-400 mt-0.5">Donatur</p>
            </div>
            <div class="text-center px-2">
              <p class="text-sm font-bold" :class="isExpired ? 'text-red-500' : 'text-slate-700'">
                {{ days !== null ? (isExpired ? 'Berakhir' : days + ' hari') : '∞' }}
              </p>
              <p class="text-[10px] text-slate-400 mt-0.5">Sisa Waktu</p>
            </div>
            <div class="text-center pl-2">
              <p class="text-sm font-bold text-slate-700">
                {{ formatRupiah(campaign.target_amount - campaign.collected_amount > 0 ? campaign.target_amount - campaign.collected_amount : 0) }}
              </p>
              <p class="text-[10px] text-slate-400 mt-0.5">Kurang</p>
            </div>
          </div>
        </div>

        <!-- Countdown Timer -->
        <!-- <CampaignCountdownTimer v-if="campaignDeadline && !isExpired" :deadline="campaignDeadline" /> -->

        <!-- ===== EXPIRED NOTICE ===== -->
        <div v-if="isExpired" class="bg-red-50 border border-red-100 rounded-2xl p-4 flex items-start gap-3">
          <svg class="w-5 h-5 text-red-400 flex-none mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <div>
            <p class="text-sm font-semibold text-red-600">Campaign Telah Berakhir</p>
            <p class="text-xs text-red-400 mt-0.5">Campaign ini tidak lagi menerima donasi</p>
          </div>
        </div>

        <!-- ===== DESCRIPTION ===== -->
        <div v-if="campaign.description" class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
          <div class="flex items-center gap-2 mb-3">
            <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
            <h2 class="text-sm font-bold text-slate-700">Tentang Campaign</h2>
          </div>
          <div
            class="prose prose-sm max-w-none text-slate-600 text-sm leading-relaxed"
            v-html="campaign.description"
          />
        </div>

        <!-- ===== TABS: Donatur / Laporan ===== -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
          <!-- Tab headers -->
          <div class="flex border-b border-slate-100">
            <button
              v-for="tab in tabs"
              :key="tab.value"
              class="flex-1 py-3 text-xs font-bold transition-colors"
              :class="activeTab === tab.value
                ? 'text-amber-600 border-b-2 border-amber-500 bg-amber-50/50'
                : 'text-slate-400 hover:text-slate-600'"
              @click="activeTab = tab.value"
            >
              {{ tab.label }}
            </button>
          </div>

          <!-- Tab content -->
          <div class="p-4">
            <CampaignDonorList v-if="activeTab === 'donors'" :campaign-slug="campaign.slug" />
            <CampaignReportList v-if="activeTab === 'reports'" :campaign-slug="campaign.slug" />
          </div>
        </div>

      </div>

      <!-- ===== STICKY BOTTOM CTA ===== -->
      <!-- ✅ PERBAIKAN: Sticky bar lebih polished dengan info nominal -->
      <div v-if="!isExpired" class="fixed left-0 right-0 bottom-16 z-50 flex justify-center pointer-events-none">
        <div class="w-full max-w-mobile px-4 py-3 pointer-events-auto">
          <div class="bg-white rounded-2xl shadow-xl shadow-black/10 border border-slate-100 flex items-center gap-3 px-4 py-3">
            <div class="flex-1">
              <p class="text-[10px] text-slate-400 font-medium">Terkumpul</p>
              <p class="text-sm font-bold text-amber-600">{{ formatRupiah(campaign.collected_amount) }}</p>
            </div>
            <button
              class="bg-amber-500 hover:bg-amber-600 active:scale-95 text-white font-bold text-sm px-6 py-2.5 rounded-xl transition-all duration-150 shadow-md shadow-amber-200 flex items-center gap-2"
              @click="navigateTo(`/donasi?campaign=${campaign.slug}`)"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
              Donasi Sekarang
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import type { CampaignDetail, ApiResponse } from '~/types/api'
import { daysRemaining, formatRupiah } from '~/utils/formatters'

const { $api } = useNuxtApp()
const route = useRoute()
const slug = route.params.slug as string
const settingsStore = useSettingsStore()

const now = ref(Date.now())

const { data: response, pending } = await useAsyncData(`campaign-${slug}`, () =>
  $api<ApiResponse<CampaignDetail>>(`/campaigns/${slug}`)
)

const campaign = computed(() => response.value?.data ?? null)

const campaignDeadline = computed(() => campaign.value?.end_date ?? null)

const days = computed(() =>
  campaign.value ? daysRemaining(campaignDeadline.value) : null
)

const isExpired = computed(() => {
  if (!campaignDeadline.value) return false
  return new Date(campaignDeadline.value).getTime() <= now.value
})

const progressPercent = computed(() => {
  const c = campaign.value
  if (!c || !c.target_amount) return 0
  return Math.min(100, Math.round((c.collected_amount / c.target_amount) * 100))
})

const activeTab = ref('donors')
const tabs = [
  { value: 'donors', label: 'Donatur' },
  { value: 'reports', label: 'Laporan' },
]

useHead({
  title: computed(() =>
    campaign.value ? `${campaign.value.title} — ${settingsStore.data?.site_name || 'Yayasan Kita'}` : 'Campaign'
  ),
  meta: computed(() =>
    campaign.value
      ? [
          { property: 'og:title', content: campaign.value.title },
          { property: 'og:description', content: `Bantu donasi untuk ${campaign.value.title}` },
          ...(campaign.value.thumbnail
            ? [{ property: 'og:image', content: campaign.value.thumbnail }]
            : []),
        ]
      : []
  ),
})
</script>