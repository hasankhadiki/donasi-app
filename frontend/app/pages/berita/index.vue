<template>
  <div class="bg-slate-50 min-h-screen">

    <!-- ===== STICKY HEADER ===== -->
    <div class="sticky top-0 z-30 bg-white px-4 pt-4 pb-3 border-b border-slate-100 space-y-3">
      <div class="flex items-center justify-between">
        <h1 class="text-lg font-bold text-slate-800">Berita</h1>
        <span v-if="!loading && items.length" class="text-xs text-slate-400 font-medium">
          {{ items.length }} artikel
        </span>
      </div>

      <!-- Search Bar -->
      <div class="relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input
          v-model="search"
          type="search"
          placeholder="Cari berita..."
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
    </div>

    <!-- ===== CONTENT ===== -->
    <div class="p-4">

      <!-- Skeleton Loading -->
      <div v-if="loading && items.length === 0" class="columns-2 gap-3 space-y-3">
        <div
          v-for="i in 6"
          :key="i"
          class="break-inside-avoid rounded-2xl overflow-hidden bg-slate-200 animate-pulse"
          :class="i % 3 === 0 ? 'h-52' : 'h-36'"
        ></div>
      </div>

      <!-- Empty State -->
      <div v-else-if="!loading && items.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
        <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
          <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-500">Tidak ada berita</p>
        <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci atau kategori</p>
      </div>

      <!-- ✅ Masonry Grid -->
      <div v-else class="columns-2 gap-3 space-y-3">
        <NuxtLink
          v-for="item in items"
          :key="item.id"
          :to="`/berita/${item.slug}`"
          class="break-inside-avoid block group"
        >
          <div class="relative overflow-hidden rounded-2xl shadow-sm border border-black/5">

            <!-- Thumbnail -->
            <img
              :src="item.thumbnail || '/placeholder-news.png'"
              :alt="item.title"
              class="w-full object-cover rounded-2xl transition-transform duration-300 group-hover:scale-105"
              loading="lazy"
            />

            <!-- ✅ PERBAIKAN: Overlay lebih kuat supaya teks terbaca -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent rounded-2xl" />

            <!-- ✅ PERBAIKAN: Category badge di atas -->
            <div v-if="item.categories" class="absolute top-2 left-2">
              <button
                v-for="cat in parseCategories(item.categories)"
                :key="cat" class="bg-amber-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">
                {{ cat }}
              </button>
            </div>

            <!-- Text overlay -->
            <div class="absolute bottom-0 left-0 right-0 p-3 text-white">
              <p class="text-xs font-semibold leading-snug line-clamp-2 drop-shadow-sm">
                {{ item.title }}
              </p>
              <p class="text-[10px] text-white/70 mt-1 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ formatDate(item.published_at) }}
              </p>
            </div>

          </div>
        </NuxtLink>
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
import type { PostListItem, Category } from '~/types/api'
import { useDebounceFn } from '@vueuse/core'
const settingsStore = useSettingsStore()

useHead({ title: `${settingsStore.data?.site_name || 'Yayasan Kita'} — Berita` })

const route = useRoute()
const api = useApiClient()

const search = ref((route.query.search as string) ?? '')
const selectedCategory = ref((route.query.category as string) ?? '')
const categories = ref<Category[]>([])

const allCategories = computed(() => [
  { id: 0, name: 'Semua', slug: '' },
  ...categories.value,
])

onMounted(async () => {
  try {
    const res = await api.get<Category[]>('/categories', { type: 'news' })
    categories.value = res.data
  } catch { /* silent */ }
})

const { items, loading, hasMore, loadMore, reset } =
  usePagination<PostListItem>(async (page) => {
    const params: Record<string, any> = { page }
    if (search.value) params.search = search.value
    if (selectedCategory.value) params.category = selectedCategory.value
    const res = await api.get<PostListItem[]>('/news', params)
    return { data: res.data, meta: res.meta! }
  })

const debouncedSearch = useDebounceFn(() => reset(), 400)

function toggleCategory(slug: string) {
  selectedCategory.value = selectedCategory.value === slug ? '' : slug
  reset()
}

function formatDate(date: string) {
  return new Date(date).toLocaleDateString('id-ID', {
    day: 'numeric', month: 'long', year: 'numeric',
  })
}

onMounted(() => reset())
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>