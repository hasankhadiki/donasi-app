<template>
  <div>
    <LayoutBackHeader title="Detail Laporan" />

    <div v-if="pending" class="p-4 space-y-3">
      <UiSkeleton shape="text" width="70%" height="18px" />
      <UiSkeleton shape="text" width="40%" height="14px" />
      <UiSkeleton shape="rect" height="200px" class="mt-4" />
    </div>

    <div v-else-if="report" class="p-4 pb-20">
      <h1 class="text-lg font-bold text-slate-800">{{ report.title }}</h1>

      <div class="flex items-center gap-2 mt-2">
        <NuxtLink
          :to="`/campaign/${report.campaign.slug}`"
          class="text-xs text-amber-600 font-medium hover:underline"
        >
          {{ report.campaign.title }}
        </NuxtLink>
        <span class="text-xs text-slate-400">{{ formatDate(report.created_at) }}</span>
      </div>

      <UiDivider class="my-4" />

      <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
        {{ report.description }}
      </div>

      <a
        v-if="report.file_url"
        :href="report.file_url"
        target="_blank"
        rel="noopener noreferrer"
        class="block mt-6"
      >
        <UiButton variant="secondary" size="lg">
          Unduh Lampiran
        </UiButton>
      </a>

      <div class="mt-4">
        <UiButton variant="ghost" size="lg" @click="$router.back()">
          Kembali
        </UiButton>
      </div>
    </div>

    <div v-else class="p-4">
      <UiEmptyState title="Laporan tidak ditemukan" description="Laporan yang kamu cari tidak tersedia" />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { DonationReport, ApiResponse } from "~/types/api";
import { formatDate } from "~/utils/formatters";

const route = useRoute();
const api = useApiClient();

const { data: response, pending } = await useAsyncData(
  `report-${route.params.id}`,
  () => api.get<DonationReport>(`/reports/${route.params.id}`),
);

const report = computed(() => response.value?.data ?? null);
</script>
