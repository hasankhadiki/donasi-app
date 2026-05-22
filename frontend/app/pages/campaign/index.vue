<template>
  <div class="bg-slate-50 min-h-screen">

    <!-- ===== SEARCH & FILTER HEADER ===== -->
    <div class="bg-white px-4 pt-4 pb-3 shadow-sm sticky top-0 z-30 space-y-3">

      <!-- Search Bar -->
      <div class="relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input
          v-model="search"
          type="search"
          placeholder="Cari campaign..."
          class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition bg-slate-50"
          @input="debouncedSearch"
        />
      </div>

      <!-- Category Chips -->
      <div v-if="categories.length" class="flex gap-2 overflow-x-auto pb-0.5 scrollbar-hide">
        <button
          v-for="cat in allCategories"
          :key="cat.slug"
          class="flex-none px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all duration-150"
          :class="selectedCategory === cat.slug
            ? 'bg-amber-500 text-white shadow-sm shadow-amber-200'
            : 'bg-slate-100 text-slate-500 hover:bg-slate-200'"
          @click="toggleCategory(cat.slug)"
        >
          {{ cat.name }}
        </button>
      </div>

      <!-- Sort & Urgent Row -->
      <div class="flex gap-2">
        <div class="flex-1 flex gap-2">
          <button
            v-for="opt in sortOptions"
            :key="opt.value"
            class="flex-1 py-2 rounded-xl text-xs font-semibold border transition-all"
            :class="sortBy === opt.value
              ? 'bg-amber-500 text-white border-amber-500'
              : 'bg-white text-slate-500 border-slate-200 hover:border-amber-300'"
            @click="sortBy = opt.value; onFilterChange()"
          >
            {{ opt.label }}
          </button>
        </div>

        <button
          class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border transition-all"
          :class="urgentOnly
            ? 'border-red-400 bg-red-50 text-red-600 shadow-sm'
            : 'border-slate-200 text-slate-500 bg-white hover:border-red-300'"
          @click="toggleUrgent"
        >
          <span
            class="w-1.5 h-1.5 rounded-full"
            :class="urgentOnly ? 'bg-red-500 animate-pulse' : 'bg-slate-300'"
          ></span>
          Mendesak
        </button>
      </div>
    </div>

    <!-- ===== CONTENT ===== -->
    <div class="px-4 pt-4 pb-8">

      <!-- Result count -->
      <p v-if="!loading && items.length" class="text-xs text-slate-400 mb-3 font-medium">
        {{ items.length }} campaign ditemukan
      </p>

      <!-- Skeleton Loading -->
      <div v-if="loading && items.length === 0" class="grid grid-cols-2 gap-3">
        <div v-for="i in 4" :key="i" class="rounded-2xl overflow-hidden bg-white shadow-sm animate-pulse">
          <div class="h-28 bg-slate-200"></div>
          <div class="p-3 space-y-2">
            <div class="h-3 bg-slate-200 rounded w-3/4"></div>
            <div class="h-3 bg-slate-200 rounded w-1/2"></div>
            <div class="h-1.5 bg-slate-200 rounded-full mt-3"></div>
          </div>
        </div>
      </div>

      <!-- Campaign Grid -->
      <div v-else-if="items.length" class="grid grid-cols-2 gap-3">
        <NuxtLink
          v-for="campaign in items"
          :key="campaign.id"
          :to="`/campaign/${campaign.slug}`"
          class="bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-100 hover:shadow-md transition-shadow duration-200 flex flex-col"
        >
          <!-- Thumbnail -->
          <div class="relative h-28 overflow-hidden bg-amber-50">
            <img
              v-if="campaign.thumbnail"
              :src="campaign.thumbnail"
              :alt="campaign.title"
              class="h-full w-full object-cover"
              loading="lazy"
            />
            <div v-else class="h-full w-full flex items-center justify-center">
              <svg class="w-8 h-8 text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </div>

            <!-- Urgent badge -->
            <span
              v-if="campaign.is_urgent"
              class="absolute top-2 left-2 bg-red-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide flex items-center gap-1"
            >
              <span class="w-1 h-1 bg-white rounded-full animate-pulse"></span>
              Urgent
            </span>
          </div>

          <!-- Info -->
          <div class="p-3 flex flex-col gap-2 flex-1">
            <h3 class="text-xs font-semibold text-slate-700 line-clamp-2 leading-snug min-h-[2.25rem]">
              {{ campaign.title }}
            </h3>

            <div class="mt-auto space-y-1.5">
              <div class="flex justify-between text-[10px]">
                <span class="font-bold text-amber-600">{{ formatRupiah(campaign.collected_amount) }}</span>
                <span class="text-slate-400">{{ clampProgress(campaign.collected_amount, campaign.target_amount) }}%</span>
              </div>
              <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div
                  class="h-full bg-gradient-to-r from-amber-400 to-amber-500 rounded-full"
                  :style="{ width: clampProgress(campaign.collected_amount, campaign.target_amount) + '%' }"
                />
              </div>
            </div>
          </div>
        </NuxtLink>
      </div>

      <!-- Empty State -->
      <div v-else-if="!loading" class="flex flex-col items-center justify-center py-16 text-center">
        <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
          <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-500">Tidak ada campaign</p>
        <p class="text-xs text-slate-400 mt-1">Coba ubah filter atau kata kunci pencarian</p>
      </div>

      <!-- Load More -->
      <div v-if="hasMore" class="mt-5">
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

    </div>
  </div>
</template>

<script setup lang="ts">
import type { CampaignListItem, Category } from '~/types/api'
import { useDebounceFn } from '@vueuse/core'
import { formatRupiah } from '~/utils/formatters'
const sttingsStore = useSettingsStore()

useHead({ title: `${sttingsStore.data?.site_name || 'Yayasan Kita'} — Daftar Campaign` })

const route = useRoute()
const api = useApiClient()

const search = ref((route.query.search as string) ?? '')
const selectedCategory = ref((route.query.category as string) ?? '')
const sortBy = ref((route.query.sort as string) ?? 'newest')
const urgentOnly = ref(route.query.urgent === 'true')

const sortOptions = [
  { value: 'newest', label: 'Terbaru' },
  { value: 'popular', label: 'Terpopuler' },
]

const categories = ref<Category[]>([])

const allCategories = computed(() => [
  { id: 0, name: 'Semua', slug: '' },
  ...categories.value,
])

function clampProgress(collected: number, target: number): number {
  if (!target) return 0
  return Math.min(100, Math.round((collected / target) * 100))
}

onMounted(async () => {
  try {
    const res = await api.get<Category[]>('/categories')
    categories.value = res.data
  } catch { /* silent */ }
})

const { items, loading, hasMore, loadMore, reset } = usePagination<CampaignListItem>(
  async (page) => {
    const params: Record<string, any> = { page, sort: sortBy.value }
    if (search.value) params.search = search.value
    if (selectedCategory.value) params.category = selectedCategory.value
    if (urgentOnly.value) params.urgent = true
    const res = await api.get<CampaignListItem[]>('/campaigns', params)
    return { data: res.data, meta: res.meta! }
  }
)

function onFilterChange() { reset() }
const debouncedSearch = useDebounceFn(() => reset(), 400)

function toggleCategory(slug: string) {
  selectedCategory.value = selectedCategory.value === slug ? '' : slug
  reset()
}

function toggleUrgent() {
  urgentOnly.value = !urgentOnly.value
  reset()
}

onMounted(() => reset())
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>