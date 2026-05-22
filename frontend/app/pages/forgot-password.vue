<template>
  <div>
    <h2 class="text-xl font-bold text-slate-800 mb-2">Lupa Password</h2>
    <p class="text-sm text-slate-500 mb-6">
      Masukkan email Anda untuk menerima link reset password.
    </p>

    <div v-if="sent" class="rounded-xl bg-green-50 border border-green-200 p-4 text-sm text-green-700">
      Link reset password telah dikirim ke email Anda.
    </div>

    <form v-else class="space-y-4" @submit.prevent="onSubmit">
      <UiInput
        v-model="values.email"
        label="Email"
        type="email"
        placeholder="email@contoh.com"
        :error="errors.email"
        @blur="validateField('email')"
      />

      <UiButton type="submit" size="lg" :loading="isSubmitting">
        Kirim Link Reset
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

const api = useApiClient()
const sent = ref(false)

const schema = z.object({
  email: z.string().min(1, 'Email wajib diisi').email('Format email tidak valid'),
})

const { values, errors, isSubmitting, validateField, handleSubmit } = useForm({
  schema,
  initialValues: { email: '' },
})

function onSubmit() {
  handleSubmit(async (data) => {
    await api.post('/auth/forgot-password', data)
    sent.value = true
  }).catch(() => {})
}
</script>
