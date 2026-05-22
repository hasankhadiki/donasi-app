<template>
  <div class="bg-slate-50 min-h-screen">
    <LayoutBackHeader title="Pembayaran" />

    <div class="flex flex-col items-center justify-center px-6 py-24 space-y-4 text-center">

      <!-- Animated icon -->
      <div class="w-20 h-20 rounded-2xl bg-amber-50 flex items-center justify-center">
        <svg class="w-10 h-10 animate-spin text-amber-500" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
        </svg>
      </div>

      <div>
        <p class="text-base font-bold text-slate-700">Memproses Pembayaran</p>
        <p class="text-sm text-slate-400 mt-1">Jangan tutup atau refresh halaman ini</p>
      </div>

      <!-- Dotted progress indicator -->
      <div class="flex items-center gap-1.5 pt-2">
        <span class="w-2 h-2 rounded-full bg-amber-500 animate-bounce" style="animation-delay: 0ms"></span>
        <span class="w-2 h-2 rounded-full bg-amber-400 animate-bounce" style="animation-delay: 150ms"></span>
        <span class="w-2 h-2 rounded-full bg-amber-300 animate-bounce" style="animation-delay: 300ms"></span>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
definePageMeta({ layout: 'blank' })

const route = useRoute()
const toast = useToast()
const { pay } = useMidtrans()

const snapToken = route.query.token as string
const donationId = route.query.id as string

onMounted(async () => {
  if (!snapToken || !donationId) {
    toast.error('Data pembayaran tidak valid')
    await navigateTo('/')
    return
  }

  try {
    const result = await pay(snapToken)

    switch (result.status) {
      case 'success':
        toast.success('Pembayaran berhasil')
        await navigateTo(`/payment/status/${donationId}`)
        break
      case 'pending':
        await navigateTo(`/payment/status/${donationId}`)
        break
      case 'error':
        toast.error('Pembayaran gagal')
        await navigateTo(`/payment/status/${donationId}`)
        break
      case 'closed':
        toast.warning('Pembayaran dibatalkan')
        await navigateTo(-1 as any)
        break
    }
  } catch {
    toast.error('Gagal memuat halaman pembayaran')
    await navigateTo(`/payment/status/${donationId}`)
  }
})
</script>