<template>
  <NuxtLink
    :to="`/campaign/${campaign.slug}`"
    class="block bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow"
  >
    <div class="relative">
      <img
        v-if="campaign.thumbnail"
        :src="campaign.thumbnail"
        :alt="campaign.title"
        class="h-40 w-full object-cover"
        loading="lazy"
      />
      <div v-else class="h-40 w-full bg-slate-200 flex items-center justify-center">
        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
          />
        </svg>
      </div>
      <UiBadge v-if="campaign.is_urgent" variant="danger" class="absolute top-2 left-2">
        Mendesak
      </UiBadge>
    </div>

    <div class="p-3">
      <h3 class="text-sm font-semibold text-slate-800 leading-tight line-clamp-1">
        {{ campaign.title }}
      </h3>
      <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
        {{ campaign.short_description }}
      </p>

      <UiProgressBar :value="progress" class="mt-3" />

      <div class="flex justify-between items-end mt-2">
        <div>
          <p class="text-xs font-semibold text-amber-600">
            {{ formatRupiah(campaign.collected_amount) }}
          </p>
          <p class="text-[10px] text-slate-400">
            dari {{ formatRupiah(campaign.target_amount) }}
          </p>
        </div>
        <div class="text-right">
          <p class="text-[10px] text-slate-500">
            <span class="font-medium">{{ formatNumber(campaign.donor_count ?? 0) }}</span> donatur
          </p>
          <p v-if="days !== null" class="text-[10px] text-slate-500">
            <span class="font-medium">{{ days }}</span> hari lagi
          </p>
        </div>
      </div>
    </div>
  </NuxtLink>
</template>

<script setup lang="ts">
import type { CampaignListItem } from '~/types/api';
import { formatRupiah, formatNumber, daysRemaining, progressPercent } from '~/utils/formatters';

const props = defineProps<{ campaign: CampaignListItem }>();

const progress = computed(() => progressPercent(props.campaign.collected_amount, props.campaign.target_amount));
const days = computed(() => daysRemaining(props.campaign.deadline ?? props.campaign.end_date ?? null));
</script>
