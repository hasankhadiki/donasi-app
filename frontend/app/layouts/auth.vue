<template>
  <div class="min-h-screen bg-slate-100 flex justify-center">
    <div class="w-full max-w-mobile bg-white shadow-xl min-h-screen flex flex-col">
      <main class="flex-1 flex flex-col justify-center px-6 py-8">
        
        <div class="text-center mb-8">

          <NuxtLink to="/" class="inline-block">

            <!-- Logo -->
            <img
              v-if="settingsStore.data?.site_logo"
              :src="settingsStore.data.site_logo"
              :alt="settingsStore.data.site_name"
              class="h-14 mx-auto mb-4"
            />

            <!-- Nama -->
            <h1
              v-else
              class="text-2xl font-bold text-amber-600 hover:opacity-80 transition"
            >
              {{ settingsStore.data?.site_name ?? 'Yayasan Kita' }}
            </h1>

          </NuxtLink>

          <!-- Tagline -->
          <p class="text-sm text-slate-500 mt-2">
            {{ settingsStore.data?.site_tagline ?? 'Platform donasi terpercaya' }}
          </p>

          <!-- Description -->
          <p
            v-if="settingsStore.data?.site_description"
            class="text-xs text-slate-400 mt-1 max-w-xs mx-auto"
          >
            {{ settingsStore.data.site_description }}
          </p>

        </div>

        <slot />
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
const settingsStore = useSettingsStore();
</script>