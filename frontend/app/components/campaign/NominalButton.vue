<template>
  <button
    @click="$emit('click')"
    class="rounded-lg py-2.5 text-center font-medium border transition text-sm"
    :class="buttonClass"
  >
    {{ label }}
  </button>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { formatRupiah } from '~/utils/formatters'

const props = defineProps<{
  amount: number
  selected: boolean
  group: 'puluhan' | 'ratusan' | 'jutaan'
}>()

const baseColor = computed(() => {
  switch (props.group) {
    case 'puluhan':
      return {
        bg: 'bg-emerald-50',
        border: 'border-emerald-300',
        text: 'text-emerald-700',
        hover: 'hover:bg-emerald-100'
      }
    case 'ratusan':
      return {
        bg: 'bg-blue-50',
        border: 'border-blue-300',
        text: 'text-blue-700',
        hover: 'hover:bg-blue-100'
      }
    case 'jutaan':
      return {
        bg: 'bg-purple-50',
        border: 'border-purple-300',
        text: 'text-purple-700',
        hover: 'hover:bg-purple-100'
      }
  }
})

const buttonClass = computed(() => {
  if (props.selected) {
    return `bg-${colorSelected.value}-500 text-white border-${colorSelected.value}-500`
  }

  return `${baseColor.value?.bg} ${baseColor.value?.border} ${baseColor.value?.text} ${baseColor.value?.hover}`
})

const colorSelected = computed(() => {
  switch (props.group) {
    case 'puluhan': return 'emerald'
    case 'ratusan': return 'blue'
    case 'jutaan': return 'purple'
  }
})

const label = computed(() => {
  if (props.amount >= 1_000_000) {
    return props.amount / 1_000_000 + ' Jt'
  }
  return formatRupiah(props.amount).replace('Rp ', 'Rp')
})
</script>