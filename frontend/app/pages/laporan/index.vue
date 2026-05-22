<template>
  <div class="pb-20">
    <div class="sticky top-0 z-30 bg-white px-4 pt-4 pb-3 border-b border-slate-100">
      <h1 class="text-lg font-bold text-slate-800 mb-3">Laporan Donasi</h1>
      <UiInput
        v-model="search"
        placeholder="Cari laporan..."
        type="search"
      />
    </div>

    <div class="p-4 space-y-3">
      <template v-if="loading && items.length === 0">
        <UiCard v-for="i in 3" :key="i">
          <UiSkeleton shape="text" width="60%" height="14px" />
          <UiSkeleton shape="text" width="40%" height="12px" class="mt-2" />
          <UiSkeleton shape="text" width="100%" height="12px" class="mt-3" />
          <UiSkeleton shape="text" width="80%" height="12px" class="mt-1" />
        </UiCard>
      </template>

      <template v-else-if="items.length > 0">
        <NuxtLink
          v-for="report in items"
          :key="report.id"
          :to="`/laporan/${report.id}`"
          class="block"
        >
          <UiCard>
            <h3 class="text-sm font-semibold text-slate-800 line-clamp-1">
              {{ report.title }}
            </h3>
            <div class="flex items-center gap-2 mt-1">
              <UiBadge>{{ report.campaign.title }}</UiBadge>
              <span class="text-xs text-slate-400">{{ formatDate(report.created_at) }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-2 line-clamp-2">
              {{ report.description }}
            </p>
          </UiCard>
        </NuxtLink>

        <div v-if="hasMore" class="pt-2">
          <UiButton
            variant="secondary"
            size="lg"
            :loading="loading"
            @click="loadMore"
          >
            Muat lebih banyak
          </UiButton>
        </div>
      </template>

      <UiEmptyState
        v-else
        title="Tidak ada laporan"
        :description="search ? 'Coba kata kunci lain' : 'Belum ada laporan tersedia'"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { DonationReport, ApiResponse, PaginationMeta } from "~/types/api";
import { formatDate } from "~/utils/formatters";

useHead({ title: 'Laporan Donasi — Yayasan Kita' });

const search = ref("");
const api = useApiClient();

const { items, loading, hasMore, loadMore, reset } = usePagination<DonationReport>(
  async (page) => {
    const params: Record<string, any> = { page };
    if (search.value) params.search = search.value;
    const res = await api.get<DonationReport[]>("/reports", params);
    return { data: res.data, meta: res.meta as PaginationMeta };
  },
);

watchDebounced(search, () => reset(), { debounce: 300 });

onMounted(() => loadMore());
</script>
