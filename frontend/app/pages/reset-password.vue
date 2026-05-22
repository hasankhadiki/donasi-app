<template>
  <div>
    <h2 class="text-xl font-bold text-slate-800 mb-6">Reset Password</h2>

    <form class="space-y-4" @submit.prevent="onSubmit">
      <UiInput
        :model-value="values.phone_number"
        label="No WhatsApp"
        type="tel"
        disabled
        :error="errors.phone_number"
      />

      <UiInput
        v-model="values.password"
        label="Kata Sandi Baru"
        type="password"
        placeholder="Minimal 6 karakter"
        :error="errors.password"
        @blur="validateField('password')"
      />

      <UiInput
        v-model="values.password_confirmation"
        label="Konfirmasi Kata Sandi"
        type="password"
        placeholder="Ulangi kata sandi baru"
        :error="errors.password_confirmation"
        @blur="validateField('password_confirmation')"
      />

      <UiButton type="submit" size="lg" :loading="isSubmitting">
        Reset Password
      </UiButton>
    </form>

    <div class="mt-6 text-center text-sm text-slate-500">
      <NuxtLink to="/login" class="text-amber-600 font-medium hover:underline">
        Kembali ke halaman masuk
      </NuxtLink>
    </div>
  </div>
</template>

<script setup lang="ts">
import { z } from 'zod'

definePageMeta({ layout: 'auth', middleware: ['guest'] })

const route = useRoute()
const api = useApiClient()
const toast = useToast()

const schema = z.object({
  phone_number: z.string().min(1, 'No WhatsApp wajib diisi'),
  token: z.string().min(1, 'Token tidak valid'),
  password: z.string().min(6, 'Kata sandi minimal 6 karakter'),
  password_confirmation: z.string().min(1, 'Konfirmasi kata sandi wajib diisi'),
}).refine((d) => d.password === d.password_confirmation, {
  message: 'Konfirmasi kata sandi tidak cocok',
  path: ['password_confirmation'],
})

const { values, errors, isSubmitting, validateField, handleSubmit } = useForm({
  schema,
  initialValues: {
    phone_number: (route.query.phone_number as string) || '',
    token: (route.query.token as string) || '',
    password: '',
    password_confirmation: '',
  },
})

function onSubmit() {
  handleSubmit(async (data) => {
    await api.post('/auth/reset-password', data)
    toast.success('Password berhasil direset. Silakan masuk.')
    await navigateTo('/login')
  }).catch(() => {})
}
</script>
