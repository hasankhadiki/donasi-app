<template>
  <div class="bg-slate-50 min-h-screen pb-24">

    <!-- ===== PROFILE HEADER ===== -->
    <div class="bg-white px-4 pt-8 pb-6 border-b border-slate-100">
      <div class="flex items-center gap-4">

        <!-- Avatar -->
        <div class="relative shrink-0">
          <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-md shadow-amber-200">
            <span class="text-2xl font-bold text-white">{{ userInitial }}</span>
          </div>
          <!-- Online dot -->
          <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-400 rounded-full border-2 border-white"></span>
        </div>

        <!-- Info -->
        <div class="min-w-0 flex-1">
          <h2 class="text-base font-bold text-slate-800 truncate">{{ authStore.userName }}</h2>
          <p class="text-sm text-slate-400 truncate flex items-center gap-1 mt-0.5">
            <svg class="w-3.5 h-3.5 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
              <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.562 4.14 1.54 5.877L.057 23.804a.5.5 0 0 0 .61.637l6.196-1.62A11.953 11.953 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.896 0-3.67-.516-5.19-1.413l-.37-.22-3.836 1.004 1.02-3.72-.242-.384A9.955 9.955 0 0 1 2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
            </svg>
            {{ authStore.user?.phone_number }}
          </p>
        </div>

      </div>
    </div>

    <!-- ===== MENU LIST ===== -->
    <div class="px-4 py-4 space-y-2">

      <!-- Menu Items -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden divide-y divide-slate-50">
        <NuxtLink
          v-for="menu in menus"
          :key="menu.to"
          :to="menu.to"
          class="flex items-center gap-3 w-full px-4 py-3.5 text-sm font-medium text-slate-700 hover:bg-amber-50 active:bg-amber-100 transition-colors group"
        >
          <!-- Icon container -->
          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 transition-colors"
            :class="menu.iconBg">
            <svg class="w-4 h-4" :class="menu.iconColor" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" :d="menu.icon" />
            </svg>
          </div>
          <span class="flex-1">{{ menu.label }}</span>
          <svg class="w-4 h-4 text-slate-300 group-hover:text-amber-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>
      </div>

      <!-- Logout -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-2">
        <button
          class="flex items-center gap-3 w-full px-4 py-3.5 text-sm font-medium text-red-500 hover:bg-red-50 active:bg-red-100 transition-colors"
          @click="logoutModal?.open()"
        >
          <div class="w-8 h-8 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
          </div>
          <span class="flex-1 text-left">Keluar</span>
        </button>
      </div>

      <!-- App version -->
      <p class="text-center text-[10px] text-slate-300 pt-2 font-medium">Yayasan Kita · v1.0.0</p>

    </div>

    <!-- ===== LOGOUT MODAL ===== -->
    <UiModal ref="logoutModal" title="Konfirmasi Keluar">
      <div class="text-center pb-2">
        <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center mx-auto mb-3">
          <svg class="w-7 h-7 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
          </svg>
        </div>
        <p class="text-sm text-slate-600 mb-5">Yakin ingin keluar dari akun ini?</p>
      </div>
      <div class="flex gap-3">
        <button
          class="flex-1 py-2.5 rounded-xl border-2 border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition"
          @click="logoutModal?.close()"
        >
          Batal
        </button>
        <button
          class="flex-1 py-2.5 rounded-xl bg-red-500 hover:bg-red-600 text-white text-sm font-semibold transition active:scale-95"
          @click="handleLogout"
        >
          Keluar
        </button>
      </div>
    </UiModal>

  </div>
</template>

<script setup lang="ts">
import { useAuthStore } from '~/stores/auth'

definePageMeta({ middleware: ['auth'] })

const settingsStore = useSettingsStore()
useHead({ title: `${settingsStore.data?.site_name || 'Yayasan Kita'} — Akun Saya` })

const authStore = useAuthStore()
const logoutModal = ref<{ open: () => void; close: () => void } | null>(null)

const userInitial = computed(() => authStore.userName.charAt(0).toUpperCase() || '?')

const menus = [
  {
    label: 'Riwayat Donasi',
    to: '/akun/donasi',
    icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
    iconBg: 'bg-amber-50',
    iconColor: 'text-amber-500',
  },
  {
    label: 'Edit Profil',
    to: '/akun/profil',
    icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
    iconBg: 'bg-blue-50',
    iconColor: 'text-blue-400',
  },
  {
    label: 'Ubah Password',
    to: '/akun/password',
    icon: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
    iconBg: 'bg-slate-100',
    iconColor: 'text-slate-400',
  },
]

function handleLogout() {
  logoutModal.value?.close()
  authStore.logout()
}
</script>