<template>
  <div class="bg-slate-50 min-h-screen">

    <!-- ===== HERO BANNER ===== -->
    <CampaignHeroBanner v-if="heroCampaigns.length" :campaigns="heroCampaigns" />

    <!-- Skeleton -->
    <div v-else-if="heroPending" class="aspect-[16/9] bg-slate-200 animate-pulse" />

    <!-- ===== QUICK DONATE ===== -->
    <!-- ✅ PERBAIKAN: Sedikit shadow atas untuk memisahkan dari hero -->
    <div class="shadow-sm">
      <CampaignQuickDonateForm />
    </div>

    <!-- ===== URGENT STRIP ===== -->
    <CampaignUrgentStrip v-if="urgentCampaigns.length" :campaigns="urgentCampaigns" />

    <!-- ===== DOA DONATUR ===== -->
    <!-- ✅ PERBAIKAN: Section lebih compact, tidak ada whitespace berlebih -->
    <section v-if="prayers.length" class="mt-2 py-6 bg-gradient-to-br from-amber-500 to-amber-400">
      <div class="px-4 mb-4">
        <h2 class="text-sm font-bold text-white">Doa & Dukungan Teman Baik</h2>
        <p class="text-xs text-amber-100 mt-0.5">
          Pesan baik dari para teman baik untuk campaign yang sedang berjalan
        </p>
      </div>

      <div class="flex gap-3 overflow-x-auto px-4 pb-1 scrollbar-hide snap-x snap-mandatory">
        <div
          v-for="item in prayers"
          :key="item.id"
          class="min-w-[240px] max-w-[240px] bg-white rounded-2xl p-4 shadow-sm snap-start"
        >
          <!-- ✅ PERBAIKAN: Quote icon dekoratif -->
          <svg class="w-5 h-5 text-amber-300 mb-1" fill="currentColor" viewBox="0 0 24 24">
            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
          </svg>
          <p class="text-sm text-slate-700 italic leading-relaxed line-clamp-3">
            {{ item.message }}
          </p>
          <div class="mt-3 flex items-center justify-between text-xs border-t border-slate-100 pt-2">
            <span class="font-bold text-amber-600">{{ item.donor_name || 'Teman Baik' }}</span>
            <span class="text-slate-400">{{ formatDate(item.created_at) }}</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Jika belum ada doa -->
    <section v-else class="mt-2 py-6 bg-gradient-to-br from-amber-500 to-amber-400 px-4">
      <h2 class="text-sm font-bold text-white mb-1">Doa & Dukungan Teman Baik</h2>
      <p class="text-xs text-amber-100">Belum ada doa yang ditampilkan</p>
    </section>

    <!-- ===== TENTANG YAYASAN ===== -->
    <!-- ✅ PERBAIKAN: Tidak ada extra whitespace, lebih compact dan selesai -->
    <section class="px-4 py-8 bg-white border-t border-slate-100">
      <div class="max-w-md mx-auto text-center">

        <!-- Logo / nama -->
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-amber-50 mb-3">
          <svg class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
          </svg>
        </div>

        <h2 class="text-base font-bold text-slate-800">
          {{ settingsStore.data?.site_name || 'Yayasan Kita' }}
        </h2>

        <p class="text-sm font-medium text-amber-600 mt-0.5">
          {{ settingsStore.data?.site_tagline || 'Duplikasi Kebaikan' }}
        </p>

        <p v-if="settingsStore.data?.site_description" class="text-sm text-slate-500 leading-relaxed mt-2 max-w-xs mx-auto">
          {{ settingsStore.data.site_description }}
        </p>

        <!-- ✅ PERBAIKAN: Social media icons lebih menonjol dan lengkap -->
        <div class="pt-5">
          <p class="text-xs text-slate-400 mb-3 uppercase tracking-widest font-medium">Ikuti kami</p>
          <div class="flex justify-center gap-3">

            <a
              v-if="settingsStore.data?.social_youtube"
              :href="settingsStore.data.social_youtube"
              target="_blank"
              class="flex items-center justify-center w-10 h-10 rounded-xl bg-red-50 text-red-500 hover:bg-red-100 hover:scale-105 transition-all"
              aria-label="YouTube"
            >
              <svg viewBox="0 0 24 24" class="w-5 h-5" fill="currentColor">
                <path d="M21.6 7.2a3 3 0 0 0-2.1-2.1C17.8 4.5 12 4.5 12 4.5s-5.8 0-7.5.6A3 3 0 0 0 2.4 7.2 31 31 0 0 0 2 12a31 31 0 0 0 .4 4.8 3 3 0 0 0 2.1 2.1c1.7.6 7.5.6 7.5.6s5.8 0 7.5-.6a3 3 0 0 0 2.1-2.1A31 31 0 0 0 22 12a31 31 0 0 0-.4-4.8zM10 15.5v-7l6 3.5-6 3.5z"/>
              </svg>
            </a>

            <a
              :href="settingsStore.data?.social_instagram || 'https://instagram.com'"
              target="_blank"
              class="flex items-center justify-center w-10 h-10 rounded-xl bg-pink-50 text-pink-500 hover:bg-pink-100 hover:scale-105 transition-all"
              aria-label="Instagram"
            >
              <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="6"/>
                <circle cx="12" cy="12" r="4"/>
                <circle cx="17.2" cy="6.8" r="1.2" fill="currentColor" stroke="none"/>
              </svg>
            </a>

            <a
              :href="settingsStore.data?.social_tiktok || 'https://tiktok.com'"
              target="_blank"
              class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 hover:scale-105 transition-all"
              aria-label="TikTok"
            >
              <svg viewBox="0 0 24 24" class="w-5 h-5" fill="currentColor">
                <path d="M16.5 3c.3 1.8 1.6 3.3 3.5 3.8v2.2c-1.5-.1-2.9-.6-4-1.5v6.3c0 3-2.5 5.2-5.4 4.9-2.3-.2-4.2-2-4.5-4.3-.4-3.2 2.1-5.9 5.2-5.9.3 0 .6 0 .9.1v2.4c-.3-.1-.6-.1-.9-.1-1.8 0-3.2 1.6-2.8 3.4.2 1 1 1.8 2 2 1.8.4 3.4-1 3.4-2.8V3h2.6z"/>
              </svg>
            </a>

          </div>
        </div>

        <!-- ✅ PERBAIKAN: Copyright kecil di bawah agar terasa selesai -->
        <p class="text-[10px] text-slate-300 mt-6">
          © {{ new Date().getFullYear() }} {{ settingsStore.data?.site_name || 'Yayasan Kita' }}. All rights reserved.
        </p>

      </div>
    </section>

  </div>
</template>

<script setup lang="ts">
import type { CampaignListItem, ApiResponse, Donation } from '~/types/api'

const { $api } = useNuxtApp()
const settingsStore = useSettingsStore();

const { data: heroData, pending: heroPending } = await useAsyncData('hero-campaigns', () =>
  $api<ApiResponse<CampaignListItem[]>>(`/campaigns`, {
    params: { sort: 'newest', per_page: 5 },
  })
)

const { data: urgentData } = await useAsyncData('urgent-campaigns', () =>
  $api<ApiResponse<CampaignListItem[]>>(`/campaigns/urgent`)
)

useHead({ title: `${settingsStore.data?.site_name || 'Yayasan Kita'} — Beranda` })

const heroCampaigns = computed(() => heroData.value?.data ?? [])
const urgentCampaigns = computed(() => urgentData.value?.data ?? [])

const { data: prayerData } = await useAsyncData('latest-prayers', () =>
  $api<ApiResponse<Donation[]>>(`/donations/prayers/list`, {
    params: { per_page: 10, page: 1 }
  })
)

const prayers = computed(() =>
  (prayerData.value?.data ?? []).filter((d: Donation) => d.message)
)

function formatDate(dateStr: string): string {
  if (!dateStr) return ''
  return new Date(dateStr).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  })
}
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>