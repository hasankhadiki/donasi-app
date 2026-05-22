<template>
  <div class="bg-slate-50 min-h-screen">

    <!-- ===== LOADING STATE ===== -->
    <div v-if="loading" class="animate-pulse">
      <div class="w-full h-64 bg-slate-200"></div>
      <div class="p-4 space-y-3">
        <div class="h-3 bg-slate-200 rounded w-1/3"></div>
        <div class="h-6 bg-slate-200 rounded w-full"></div>
        <div class="h-6 bg-slate-200 rounded w-3/4"></div>
        <div class="space-y-2 mt-6">
          <div class="h-3 bg-slate-200 rounded"></div>
          <div class="h-3 bg-slate-200 rounded"></div>
          <div class="h-3 bg-slate-200 rounded w-5/6"></div>
          <div class="h-3 bg-slate-200 rounded"></div>
          <div class="h-3 bg-slate-200 rounded w-4/6"></div>
        </div>
      </div>
    </div>

    <!-- ===== ERROR STATE ===== -->
    <div v-else-if="!news" class="flex flex-col items-center justify-center py-24 px-8 text-center">
      <div class="w-20 h-20 rounded-3xl bg-slate-100 flex items-center justify-center mb-5">
        <svg class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
        </svg>
      </div>
      <p class="text-base font-bold text-slate-600">Berita Tidak Ditemukan</p>
      <p class="text-sm text-slate-400 mt-1 mb-5">Berita yang kamu cari tidak tersedia</p>
      <button
        class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition"
        @click="navigateTo('/berita')">
        Kembali ke Berita
      </button>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div v-else class="pb-10">

      <!-- ✅ Cover Image dengan overlay gradient -->
      <div v-viewer class="relative">
        <img
          v-if="news.thumbnail"
          :src="news.thumbnail"
          :alt="news.title"
          class="w-full h-64 object-cover cursor-zoom-in"
        />
        <div v-else class="w-full h-48 bg-amber-50 flex items-center justify-center">
          <svg class="w-14 h-14 text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
          </svg>
        </div>

        <!-- Gradient overlay -->
        <div v-if="news.thumbnail"
          class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none" />

        <!-- ✅ Category badge di atas foto -->
        <div v-if="news.categories" class="absolute top-3 left-3">
          <!-- berita-slug.vue: badge di foto -->
          <span v-for="cat in parseCategories(news.categories)" :key="cat"
            class="bg-amber-500 text-white text-[10px] font-bold px-3 py-1 rounded-full ...">
            {{ cat }}
          </span>
        </div>
      </div>

      <!-- ===== ARTIKEL BODY ===== -->
      <div class="p-4 space-y-4">

        <!-- ✅ Meta info -->
        <div class="flex items-center gap-2 text-xs text-slate-400 font-medium">
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          {{ formatDate(news.published_at) }}

          <span v-if="news.author" class="flex items-center gap-1">
            <span class="text-slate-200">•</span>
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            {{ news.author }}
          </span>
        </div>

        <!-- ✅ Judul -->
        <h1 class="text-xl font-bold text-slate-800 leading-snug">
          {{ news.title }}
        </h1>

        <!-- ✅ Divider aksen amber -->
        <div class="flex items-center gap-2">
          <div class="w-8 h-0.5 bg-amber-500 rounded-full"></div>
          <div class="w-3 h-0.5 bg-amber-300 rounded-full"></div>
          <div class="w-1.5 h-0.5 bg-amber-200 rounded-full"></div>
        </div>

        <!-- ✅ Konten artikel dalam card putih -->
        <div v-if="news.content" class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
          <div class="prose prose-sm max-w-none text-slate-700 leading-relaxed
              prose-headings:font-bold prose-headings:text-slate-800
              prose-a:text-amber-600 prose-a:no-underline hover:prose-a:underline
              prose-img:rounded-xl prose-img:shadow-sm" v-html="news.content" />
        </div>

        <!-- ✅ Share section -->
        <div class="bg-amber-50 rounded-2xl p-4 border border-amber-100 flex items-center gap-3">
          <div class="flex-1">
            <p class="text-xs font-bold text-amber-700">Bagikan artikel ini</p>
            <p class="text-[10px] text-amber-500 mt-0.5">Sebarkan kebaikan kepada orang lain</p>
          </div>
          <button
            class="flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 active:scale-95 text-white text-xs font-bold px-4 py-2 rounded-xl transition-all"
            @click="shareArticle">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
            </svg>
            Bagikan
          </button>
        </div>

        <!-- ✅ Back button -->
        <button
          class="w-full py-3 rounded-xl border-2 border-slate-200 text-sm font-semibold text-slate-500 hover:bg-slate-50 hover:border-slate-300 transition flex items-center justify-center gap-2"
          @click="navigateTo('/berita')">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Kembali ke Daftar Berita
        </button>

      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { PostDetail } from '~/types/api'

const route = useRoute()
const api = useApiClient()
const settingsStore = useSettingsStore()

const news = ref<PostDetail | null>(null)
const loading = ref(true)

function formatDate(date: string) {
  return new Date(date).toLocaleDateString('id-ID', {
    day: 'numeric', month: 'long', year: 'numeric',
  })
}

async function shareArticle() {
  const url = window.location.href
  const title = news.value?.title ?? `${settingsStore.data?.site_name || 'Yayasan Kita'} — Berita`

  if (navigator.share) {
    try {
      await navigator.share({ title, url })
    } catch { /* user cancelled */ }
  } else {
    await navigator.clipboard.writeText(url)
    alert('Link berhasil disalin!')
  }
}

onMounted(async () => {
  try {
    const res = await api.get<PostDetail>(`/news/${route.params.slug}`)
    news.value = res.data
  } catch {
    news.value = null
  } finally {
    loading.value = false
  }
})

useHead({
  title: computed(() =>
    news.value ? `${news.value.title} — Yayasan Kita` : 'Berita'
  ),
  meta: computed(() =>
    news.value
      ? [
        { property: 'og:title', content: news.value.title },
        ...(news.value.thumbnail
          ? [{ property: 'og:image', content: news.value.thumbnail }]
          : []),
      ]
      : []
  ),
})
</script>