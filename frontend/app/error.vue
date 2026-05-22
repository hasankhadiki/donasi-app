<template>
  <div class="min-h-screen bg-slate-100 flex justify-center">
    <div class="w-full max-w-mobile bg-white shadow-xl min-h-screen flex flex-col items-center justify-center px-6">
      <div class="text-6xl font-bold text-slate-200 mb-2">
        {{ error?.statusCode ?? 500 }}
      </div>
      <h1 class="text-lg font-semibold text-slate-700 mb-2">
        {{ error?.statusCode === 404 ? "Halaman tidak ditemukan" : "Terjadi kesalahan" }}
      </h1>
      <p class="text-sm text-slate-500 text-center mb-6">
        {{ error?.statusCode === 404
          ? "Halaman yang Anda cari tidak tersedia."
          : "Silakan coba lagi nanti."
        }}
      </p>
      <button class="btn-primary max-w-[200px]" @click="handleError">
        Kembali ke Beranda
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
defineProps<{ error: { statusCode: number; statusMessage?: string } }>();

function handleError() {
  clearError({ redirect: "/" });
}
</script>
