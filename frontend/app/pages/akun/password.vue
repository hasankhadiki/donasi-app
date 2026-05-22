<template>
  <div class="bg-slate-50 min-h-screen pb-24">
    <LayoutBackHeader title="Ubah Password" />

    <div class="p-4 space-y-4">

      <!-- Info banner -->
      <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-xs text-amber-700 leading-relaxed">
          Setelah password berhasil diubah, kamu akan otomatis keluar dan perlu login ulang.
        </p>
      </div>

      <!-- Form Card -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-4 pt-4 pb-1">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
            <h2 class="text-sm font-bold text-slate-700">Keamanan Akun</h2>
          </div>
        </div>

        <form class="px-4 pb-4 space-y-3" @submit.prevent="onSubmit">

          <!-- Password Saat Ini -->
          <div class="space-y-1">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Password Saat Ini</label>
            <div class="relative">
              <input
                v-model="values.current_password"
                :type="showCurrent ? 'text' : 'password'"
                placeholder="Masukkan password saat ini"
                class="w-full border rounded-xl px-3 pr-10 py-2.5 text-sm outline-none transition"
                :class="errors.current_password
                  ? 'border-red-400 focus:ring-2 focus:ring-red-100'
                  : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
                @blur="validateField('current_password')"
              />
              <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition" @click="showCurrent = !showCurrent">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path v-if="showCurrent" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                  <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
              </button>
            </div>
            <p v-if="errors.current_password" class="text-red-500 text-xs">{{ errors.current_password }}</p>
          </div>

          <!-- Divider -->
          <div class="flex items-center gap-2 py-1">
            <div class="flex-1 h-px bg-slate-100"></div>
            <span class="text-[10px] text-slate-300 font-medium uppercase tracking-widest">Baru</span>
            <div class="flex-1 h-px bg-slate-100"></div>
          </div>

          <!-- Password Baru -->
          <div class="space-y-1">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Password Baru</label>
            <div class="relative">
              <input
                v-model="values.password"
                :type="showNew ? 'text' : 'password'"
                placeholder="Minimal 6 karakter"
                class="w-full border rounded-xl px-3 pr-10 py-2.5 text-sm outline-none transition"
                :class="errors.password
                  ? 'border-red-400 focus:ring-2 focus:ring-red-100'
                  : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
                @blur="validateField('password')"
              />
              <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition" @click="showNew = !showNew">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path v-if="showNew" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                  <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
              </button>
            </div>
            <p v-if="errors.password" class="text-red-500 text-xs">{{ errors.password }}</p>
          </div>

          <!-- Konfirmasi Password -->
          <div class="space-y-1">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Konfirmasi Password Baru</label>
            <div class="relative">
              <input
                v-model="values.password_confirmation"
                :type="showConfirm ? 'text' : 'password'"
                placeholder="Ulangi password baru"
                class="w-full border rounded-xl px-3 pr-10 py-2.5 text-sm outline-none transition"
                :class="errors.password_confirmation
                  ? 'border-red-400 focus:ring-2 focus:ring-red-100'
                  : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
                @blur="validateField('password_confirmation')"
              />
              <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition" @click="showConfirm = !showConfirm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path v-if="showConfirm" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                  <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
              </button>
            </div>
            <p v-if="errors.password_confirmation" class="text-red-500 text-xs">{{ errors.password_confirmation }}</p>
          </div>

          <!-- Submit -->
          <button
            type="submit"
            class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 active:scale-95 text-white font-bold text-sm transition-all mt-2 flex items-center justify-center gap-2 disabled:opacity-60"
            :disabled="isSubmitting"
          >
            <svg v-if="isSubmitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            {{ isSubmitting ? 'Menyimpan...' : 'Ubah Password' }}
          </button>

        </form>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import { z } from 'zod'
import { useAuthStore } from '~/stores/auth'

definePageMeta({ middleware: ['auth'] })
const settingsStore = useSettingsStore()
useHead({ title: `${settingsStore.data?.site_name || 'Yayasan Kita'} — Ubah Password` })

const authStore = useAuthStore()
const api = useApiClient()
const toast = useToast()

const showCurrent = ref(false)
const showNew = ref(false)
const showConfirm = ref(false)

const schema = z.object({
  current_password: z.string().min(1, 'Password saat ini wajib diisi'),
  password: z.string().min(6, 'Password baru minimal 6 karakter'),
  password_confirmation: z.string().min(1, 'Konfirmasi password wajib diisi'),
}).refine((d) => d.password === d.password_confirmation, {
  message: 'Konfirmasi password tidak cocok',
  path: ['password_confirmation'],
})

const { values, errors, isSubmitting, validateField, handleSubmit } = useForm({
  schema,
  initialValues: {
    current_password: '',
    password: '',
    password_confirmation: '',
  },
})

function onSubmit() {
  handleSubmit(async (data) => {
    await api.put('/auth/update-password', data)
    toast.success('Password berhasil diubah')
    authStore.logout()
  }).catch(() => {})
}
</script>