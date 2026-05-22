<template>
  <div v-if="campaigns.length" class="relative">
    <!-- Scroll Container -->
    <div
      ref="scrollContainer"
      class="flex overflow-x-auto snap-x snap-mandatory scrollbar-hide"
      @touchstart="pauseAutoScroll"
      @touchend="resumeAutoScroll"
    >
      <NuxtLink
        v-for="item in campaigns"
        :key="item.id"
        :to="`/campaign/${item.slug}`"
        class="flex-none w-full snap-center relative"
      >
        <div class="aspect-[16/9] relative overflow-hidden">
          <!-- Thumbnail -->
          <img
            v-if="item.thumbnail"
            :src="item.thumbnail"
            :alt="item.title"
            class="w-full h-full object-cover scale-105 transition-transform duration-700"
          />
          <div v-else class="w-full h-full bg-amber-100" />

          <!-- ✅ PERBAIKAN: Overlay lebih kuat agar teks mudah dibaca -->
          <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/10" />

          <!-- ✅ PERBAIKAN: Badge urgent lebih menonjol -->
          <div class="absolute top-3 left-3">
            <span
              v-if="item.is_urgent"
              class="inline-flex items-center gap-1 bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wide shadow-lg"
            >
              <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
              Mendesak
            </span>
          </div>

          <!-- ✅ PERBAIKAN: Teks lebih besar, lebih readable, ada progress bar -->
          <div class="absolute bottom-0 left-0 right-0 p-4 space-y-2">
            <h2 class="text-white font-bold text-base leading-snug line-clamp-2 drop-shadow-md">
              {{ item.title }}
            </h2>

            <!-- Progress info -->
            <div class="flex items-center justify-between text-xs text-white/80">
              <span class="font-semibold text-amber-300">{{ formatRupiah(item.collected_amount) }}</span>
              <span class="text-white/60">terkumpul</span>
            </div>

            <!-- ✅ PERBAIKAN: Progress bar di hero -->
            <div class="w-full h-1.5 bg-white/20 rounded-full overflow-hidden">
              <div
                class="h-full bg-amber-400 rounded-full transition-all duration-500"
                :style="{ width: clampProgress(item.collected_amount, item.target_amount) + '%' }"
              />
            </div>
          </div>
        </div>
      </NuxtLink>
    </div>

    <!-- ✅ PERBAIKAN: Dot indicators lebih besar dan terpusat dengan jelas -->
    <div v-if="campaigns.length > 1" class="flex justify-center gap-2 mt-3 pb-1">
      <button
        v-for="(_, idx) in campaigns"
        :key="idx"
        class="rounded-full transition-all duration-300"
        :class="idx === activeIndex
          ? 'bg-amber-600 w-5 h-2'
          : 'bg-slate-300 w-2 h-2'"
        @click="scrollTo(idx)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { CampaignListItem } from '~/types/api'
import { formatRupiah } from '~/utils/formatters'

defineProps<{ campaigns: CampaignListItem[] }>()

const scrollContainer = ref<HTMLElement | null>(null)
const activeIndex = ref(0)
let autoScrollTimer: ReturnType<typeof setInterval> | null = null

function clampProgress(collected: number, target: number): number {
  if (!target || target === 0) return 0
  return Math.min(100, Math.round((collected / target) * 100))
}

function scrollTo(idx: number) {
  if (!scrollContainer.value) return
  const width = scrollContainer.value.offsetWidth
  scrollContainer.value.scrollTo({ left: width * idx, behavior: 'smooth' })
  activeIndex.value = idx
}

function startAutoScroll() {
  autoScrollTimer = setInterval(() => {
    if (!scrollContainer.value) return
    const total = scrollContainer.value.children.length
    const next = (activeIndex.value + 1) % total
    scrollTo(next)
  }, 4000)
}

function pauseAutoScroll() {
  if (autoScrollTimer) clearInterval(autoScrollTimer)
}

function resumeAutoScroll() {
  pauseAutoScroll()
  startAutoScroll()
}

onMounted(() => {
  startAutoScroll()
  scrollContainer.value?.addEventListener('scroll', () => {
    if (!scrollContainer.value) return
    const width = scrollContainer.value.offsetWidth
    activeIndex.value = Math.round(scrollContainer.value.scrollLeft / width)
  })
})

onUnmounted(() => pauseAutoScroll())
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>