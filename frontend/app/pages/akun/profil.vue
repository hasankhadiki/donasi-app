<template>
  <div class="bg-slate-50 min-h-screen pb-24">
    <LayoutBackHeader title="Edit Profil" />

    <div class="p-4 space-y-4">

      <!-- ===== AVATAR SECTION ===== -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex flex-col items-center gap-2">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-md shadow-amber-200">
          <span class="text-2xl font-bold text-white">{{ userInitial }}</span>
        </div>
        <p class="text-sm font-semibold text-slate-700">{{ authStore.userName }}</p>
        <p class="text-xs text-slate-400">{{ authStore.user?.phone_number }}</p>
      </div>

      <!-- ===== FORM ===== -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-4 pt-4 pb-1">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
            <h2 class="text-sm font-bold text-slate-700">Informasi Akun</h2>
          </div>
        </div>

        <form class="px-4 pb-4 space-y-3" @submit.prevent="onSubmit">

          <!-- Nama -->
          <div class="space-y-1">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Nama Lengkap</label>
            <input
              v-model="values.name"
              type="text"
              placeholder="Nama lengkap Anda"
              class="w-full border rounded-xl px-3 py-2.5 text-sm outline-none transition"
              :class="errors.name
                ? 'border-red-400 focus:ring-2 focus:ring-red-100'
                : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
              @blur="validateField('name')"
            />
            <p v-if="errors.name" class="text-red-500 text-xs">{{ errors.name }}</p>
          </div>

          <!-- WhatsApp -->
          <div class="space-y-1">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">No. WhatsApp</label>
            <div class="relative">
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.562 4.14 1.54 5.877L.057 23.804a.5.5 0 0 0 .61.637l6.196-1.62A11.953 11.953 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.896 0-3.67-.516-5.19-1.413l-.37-.22-3.836 1.004 1.02-3.72-.242-.384A9.955 9.955 0 0 1 2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
              </svg>
              <input
                v-model="values.phone_number"
                type="tel"
                placeholder="08xxxxxxxxxx"
                class="w-full border rounded-xl pl-9 pr-3 py-2.5 text-sm outline-none transition"
                :class="errors.phone_number
                  ? 'border-red-400 focus:ring-2 focus:ring-red-100'
                  : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
                @blur="validateField('phone_number')"
              />
            </div>
            <p v-if="errors.phone_number" class="text-red-500 text-xs">{{ errors.phone_number }}</p>
          </div>

          <!-- Email -->
          <div class="space-y-1">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">
              Email <span class="normal-case font-normal text-slate-400">(opsional)</span>
            </label>
            <input
              v-model="values.email"
              type="email"
              placeholder="email@contoh.com"
              class="w-full border rounded-xl px-3 py-2.5 text-sm outline-none transition"
              :class="errors.email
                ? 'border-red-400 focus:ring-2 focus:ring-red-100'
                : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
            />
            <p v-if="errors.email" class="text-red-500 text-xs">{{ errors.email }}</p>
          </div>

          <!-- Alamat -->
          <div class="space-y-1">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">
              Alamat <span class="normal-case font-normal text-slate-400">(opsional)</span>
            </label>
            <input
              v-model="values.address"
              type="text"
              placeholder="Alamat lengkap"
              class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition"
            />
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
            {{ isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan' }}
          </button>

        </form>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import { z } from 'zod'
import type { User } from '~/types/api'
import { useAuthStore } from '~/stores/auth'

definePageMeta({ middleware: ['auth'] })
const settingsStore = useSettingsStore()
useHead({ title: `${settingsStore.data?.site_name || 'Yayasan Kita'} — Edit Profil` })

const authStore = useAuthStore()
const api = useApiClient()
const toast = useToast()

const userInitial = computed(() => authStore.userName.charAt(0).toUpperCase() || '?')

const schema = z.object({
  name: z.string().min(1, 'Nama wajib diisi'),
  phone_number: z.string().min(1, 'No WhatsApp wajib diisi'),
  email: z.string().email('Format email tidak valid').or(z.literal('')).optional(),
  address: z.string().optional(),
})

const { values, errors, isSubmitting, validateField, handleSubmit } = useForm({
  schema,
  initialValues: {
    name: authStore.user?.name ?? '',
    phone_number: authStore.user?.phone_number ?? '',
    email: authStore.user?.email ?? '',
    address: authStore.user?.address ?? '',
  },
})

function onSubmit() {
  handleSubmit(async (data) => {
    const res = await api.put<User>('/auth/update-profile', data)
    authStore.user = res.data
    toast.success('Profil berhasil diperbarui')
  }).catch(() => {})
}
</script>