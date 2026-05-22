<template>
  <section v-if="campaigns.length" class="py-5 bg-white border-t border-slate-100">
    <!-- Header -->
    <div class="flex justify-between items-center px-4 mb-3">
      <div class="flex items-center gap-2">
        <div class="w-1 h-5 bg-red-500 rounded-full"></div>
        <h2 class="text-sm font-bold text-slate-800">Butuh Bantuan Segera</h2>
      </div>
      <NuxtLink
        to="/campaign?urgent=true"
        class="text-xs text-amber-600 font-semibold hover:text-amber-700 transition flex items-center gap-1"
      >
        Lihat Semua
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </NuxtLink>
    </div>

    <!-- Cards scroll -->
    <div class="flex gap-3 overflow-x-auto px-4 pb-3 scrollbar-hide">
      <NuxtLink
        v-for="item in campaigns"
        :key="item.id"
        :to="`/campaign/${item.slug}`"
        class="flex-none w-44 bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-100 hover:shadow-md transition-shadow duration-200"
      >
        <!-- Thumbnail -->
        <div class="relative h-24 overflow-hidden">
          <img
            v-if="item.thumbnail"
            :src="item.thumbnail"
            :alt="item.title"
            class="h-full w-full object-cover"
            loading="lazy"
          />
          <div v-else class="h-full w-full bg-amber-50 flex items-center justify-center">
            <svg class="w-8 h-8 text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
          </div>

          <!-- ✅ PERBAIKAN: Badge urgent di thumbnail -->
          <span class="absolute top-2 left-2 bg-red-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">
            Urgent
          </span>
        </div>

        <!-- Content -->
        <div class="p-3 space-y-2">
          <h3 class="text-xs font-semibold text-slate-700 line-clamp-2 leading-snug min-h-[2.5rem]">
            {{ item.title }}
          </h3>

          <!-- ✅ PERBAIKAN: Progress bar dengan persentase yang informatif -->
          <div class="space-y-1">
            <div class="flex justify-between text-[10px]">
              <span class="text-amber-600 font-bold">{{ formatRupiah(item.collected_amount) }}</span>
              <span class="text-slate-400 font-medium">{{ clampProgress(item.collected_amount, item.target_amount) }}%</span>
            </div>
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
              <div
                class="h-full bg-gradient-to-r from-amber-400 to-amber-500 rounded-full transition-all duration-500"
                :style="{ width: clampProgress(item.collected_amount, item.target_amount) + '%' }"
              />
            </div>
            <p class="text-[10px] text-slate-400">
              dari {{ formatRupiah(item.target_amount) }}
            </p>
          </div>
        </div>
      </NuxtLink>
    </div>
  </section>
</template>

<script setup lang="ts">
import type { CampaignListItem } from '~/types/api'
import { formatRupiah } from '~/utils/formatters'

defineProps<{ campaigns: CampaignListItem[] }>()

function clampProgress(collected: number, target: number): number {
  if (!target || target === 0) return 0
  return Math.min(100, Math.round((collected / target) * 100))
}
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>