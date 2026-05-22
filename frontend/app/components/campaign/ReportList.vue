<template>
  <div class="py-3">
    <div v-if="items.length" class="space-y-3 px-4">
      <div
        v-for="report in items"
        :key="report.id"
        class="border border-slate-100 rounded-lg p-3"
      >
        <h4 class="text-sm font-semibold text-slate-700">{{ report.title }}</h4>
        <p class="text-[10px] text-slate-400 mt-0.5">{{ formatDate(report.created_at) }}</p>
        <p class="text-xs text-slate-500 mt-2 line-clamp-3">{{ report.description }}</p>
        <a
          v-if="report.file_url"
          :href="report.file_url"
          target="_blank"
          class="inline-flex items-center gap-1 text-xs text-amber-600 font-medium mt-2"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
            />
          </svg>
          Unduh Laporan
        </a>
      </div>
    </div>

    <UiEmptyState
      v-else-if="!loading"
      title="Belum ada laporan"
      description="Laporan penggunaan dana akan ditampilkan di sini"
    />

    <div v-if="hasMore" class="px-4 mt-4">
      <UiButton variant="secondary" size="lg" :loading="loading" @click="loadMore">
        Muat Lebih Banyak
      </UiButton>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { DonationReport } from '~/types/api';
import { formatDate } from '~/utils/formatters';

const props = defineProps<{ campaignSlug: string }>();

const api = useApiClient();

const { items, loading, hasMore, loadMore } = usePagination<DonationReport>(async (page) => {
  const res = await api.get<DonationReport[]>(`/campaigns/${props.campaignSlug}/reports`, { page });
  return { data: res.data, meta: res.meta! };
});

onMounted(() => loadMore());
</script>
