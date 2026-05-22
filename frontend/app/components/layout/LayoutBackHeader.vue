<template>
  <header class="sticky top-0 z-40 bg-white border-b border-slate-100 shadow-sm">
    <div class="flex items-center gap-3 px-4 py-3">

      <!-- Back Button -->
      <button
        class="w-8 h-8 -ml-1 flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 active:bg-slate-200 transition-colors"
        @click="goBack"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
      </button>

      <!-- Title -->
      <h1 class="text-base font-bold text-slate-800 truncate flex-1">{{ title }}</h1>

      <!-- Optional right slot -->
      <slot name="right" />

    </div>
  </header>
</template>

<script setup lang="ts">
defineProps<{ title: string }>()

const router = useRouter()

function goBack() {
  if (window.history.length > 1) {
    router.back()
  } else {
    navigateTo('/')
  }
}
</script>