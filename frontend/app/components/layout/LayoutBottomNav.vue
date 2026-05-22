<template>
  <nav class="sticky bottom-0 z-40 bg-white border-t border-slate-100 shadow-[0_-2px_12px_rgba(0,0,0,0.06)]">
    <div class="flex items-center justify-around px-2 py-1">
      <NuxtLink
        v-for="item in navItems"
        :key="item.to"
        :to="item.to"
        class="flex flex-col items-center gap-0.5 px-4 py-2 rounded-2xl transition-colors relative"
        :class="isActive(item.to)
          ? 'text-amber-600'
          : 'text-slate-400 hover:text-slate-600'"
      >
        <!-- Active pill indicator -->
        <!-- <span
          v-if="isActive(item.to)"
          class="absolute top-1 left-1/2 -translate-x-1/2 w-6 h-0.5 bg-amber-500 rounded-full"
        /> -->

        <component :is="item.icon" class="w-5 h-5 transition-transform" :class="isActive(item.to) ? 'scale-110' : ''" />
        <span class="text-[10px] font-semibold">{{ item.label }}</span>
      </NuxtLink>
    </div>
  </nav>
</template>

<script setup lang="ts">
import { useAuthStore } from '~/stores/auth'

const route = useRoute()
const auth = useAuthStore()

const isActive = (path: string) => {
  if (path === '/') return route.path === '/'
  return route.path.startsWith(path)
}

const makeIcon = (d: string | object[]) =>
  defineComponent({
    render: () =>
      h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'stroke-width': '2', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' },
        Array.isArray(d)
          ? d.map(attrs => h('path', attrs))
          : [h('path', { d })]
      ),
  })

const IconHome = defineComponent({
  render: () =>
    h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1' }),
    ]),
})

const IconCampaign = defineComponent({
  render: () =>
    h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z' }),
    ]),
})

const IconPost = defineComponent({
  render: () =>
    h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M9 12h6m-6 4h6M7 4h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z' }),
    ]),
})

const IconAccount = defineComponent({
  render: () =>
    h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z' }),
    ]),
})

const navItems = computed(() => [
  { to: '/', label: 'Beranda', icon: IconHome },
  { to: '/campaign', label: 'Campaign', icon: IconCampaign },
  { to: '/berita', label: 'Post', icon: IconPost },
  { to: auth.isLoggedIn ? '/akun' : '/login', label: 'Akun', icon: IconAccount },
])
</script>