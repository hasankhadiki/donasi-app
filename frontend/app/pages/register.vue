<template>
  <div class="px-2 py-2">

    <!-- ===== FORM CARD ===== -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 space-y-3">

      <form class="space-y-3" @submit.prevent="onSubmit">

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

        <!-- Divider password -->
        <div class="flex items-center gap-2 py-1">
          <div class="flex-1 h-px bg-slate-100"></div>
          <span class="text-[10px] text-slate-300 font-medium uppercase tracking-widest">Keamanan</span>
          <div class="flex-1 h-px bg-slate-100"></div>
        </div>

        <!-- Password -->
        <div class="space-y-1">
          <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Kata Sandi</label>
          <div class="relative">
            <input
              v-model="values.password"
              :type="showPassword ? 'text' : 'password'"
              placeholder="Minimal 6 karakter"
              class="w-full border rounded-xl px-3 pr-10 py-2.5 text-sm outline-none transition"
              :class="errors.password
                ? 'border-red-400 focus:ring-2 focus:ring-red-100'
                : 'border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100'"
              @blur="validateField('password')"
            />
            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition" @click="showPassword = !showPassword">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path v-if="showPassword" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </button>
          </div>
          <p v-if="errors.password" class="text-red-500 text-xs">{{ errors.password }}</p>
        </div>

        <!-- Konfirmasi Password -->
        <div class="space-y-1">
          <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Konfirmasi Kata Sandi</label>
          <div class="relative">
            <input
              v-model="values.password_confirmation"
              :type="showConfirm ? 'text' : 'password'"
              placeholder="Ulangi kata sandi"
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
          class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 active:scale-95 text-white font-bold text-sm transition-all flex items-center justify-center gap-2 disabled:opacity-60 mt-1"
          :disabled="isSubmitting"
        >
          <svg v-if="isSubmitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>
          {{ isSubmitting ? 'Mendaftarkan...' : 'Daftar' }}
        </button>

      </form>
    </div>

    <!-- ===== LOGIN LINK ===== -->
    <p class="text-center text-sm text-slate-500 mt-5">
      Sudah punya akun?
      <NuxtLink to="/login" class="text-amber-600 font-bold hover:text-amber-700 transition">
        Masuk
      </NuxtLink>
    </p>

  </div>
</template>

<script setup lang="ts">
import { z } from 'zod'
import { useAuthStore } from '~/stores/auth'

definePageMeta({ layout: 'auth', middleware: ['guest'] })
const settingsStore = useSettingsStore()
useHead({ title: `${settingsStore.data?.site_name || 'Yayasan Kita'} — Daftar` })

const authStore = useAuthStore()
const toast = useToast()

const showPassword = ref(false)
const showConfirm = ref(false)

const schema = z.object({
  name: z.string().min(1, 'Nama wajib diisi'),
  phone_number: z.string().min(1, 'No WhatsApp wajib diisi'),
  email: z.string().email('Format email tidak valid').or(z.literal('')).optional(),
  address: z.string().optional(),
  password: z.string().min(6, 'Kata sandi minimal 6 karakter'),
  password_confirmation: z.string().min(1, 'Konfirmasi kata sandi wajib diisi'),
}).refine((d) => d.password === d.password_confirmation, {
  message: 'Konfirmasi kata sandi tidak cocok',
  path: ['password_confirmation'],
})

const { values, errors, isSubmitting, validateField, handleSubmit } = useForm({
  schema,
  initialValues: {
    name: '',
    phone_number: '',
    email: '',
    address: '',
    password: '',
    password_confirmation: '',
  },
})

function onSubmit() {
  handleSubmit(async (data) => {
    await authStore.register(data)
    toast.success('Pendaftaran berhasil')
    await navigateTo('/')
  }).catch(() => {})
}
</script>