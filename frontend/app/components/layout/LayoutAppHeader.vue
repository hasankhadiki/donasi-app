<template>
  <header class="sticky top-0 z-40 bg-white border-b border-slate-100 shadow-sm">
    <div class="flex items-center justify-between px-4 py-3">

      <!-- Logo / Site Name -->
      <NuxtLink to="/" class="flex items-center gap-2">
        <img
          v-if="settingsStore.data?.site_logo"
          :src="settingsStore.data.site_logo"
          :alt="settingsStore.data.site_name"
          class="h-8 w-auto"
        />
        <span v-else class="text-base font-bold text-amber-600 tracking-tight">
          {{ settingsStore.data?.site_name ?? 'Yayasan Kita' }}
        </span>
      </NuxtLink>

      <!-- Auth Section -->
      <NuxtLink
        v-if="!auth.isLoggedIn"
        to="/login"
        class="text-sm font-semibold text-amber-600 hover:text-amber-700 transition px-3 py-1.5 rounded-xl hover:bg-amber-50"
      >
        Masuk
      </NuxtLink>

      <!-- Logged in: avatar button -->
      <button
        v-else
        class="flex items-center gap-2 group"
        @click="navigateTo('/akun')"
      >
        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-sm shadow-amber-200 group-hover:shadow-md transition-shadow">
          <span class="text-xs font-bold text-white">
            {{ auth.userName.charAt(0).toUpperCase() }}
          </span>
        </div>
      </button>

    </div>
  </header>
</template>

<script setup lang="ts">
import { useAuthStore } from '~/stores/auth'

const auth = useAuthStore()
const settingsStore = useSettingsStore();

</script>