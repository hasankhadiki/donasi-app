<template>
  <div class="py-3">
    <div v-if="items.length" class="space-y-3">
      <div
        v-for="donor in items"
        :key="donor.id"
        class="flex gap-3 px-4"
      >
        <div class="w-9 h-9 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
          <span class="text-xs font-bold text-amber-600">
            {{ donor.donor_name.charAt(0).toUpperCase() }}
          </span>
        </div>
        <div class="flex-1 min-w-0">
          <div class="flex justify-between items-start">
            <p class="text-sm font-medium text-slate-700 truncate">
              {{ donor.donor_name }}
            </p>
            <p class="text-xs font-semibold text-amber-600 flex-shrink-0 ml-2">
              {{ formatRupiah(donor.amount) }}
            </p>
          </div>
          <p class="text-[10px] text-slate-400 mt-0.5">
            {{ formatRelativeDate(donor.created_at) }}
          </p>
          <p v-if="donor.message && donor.is_message_visible" class="text-xs text-slate-500 mt-1 line-clamp-2">
            {{ donor.message }}
          </p>
        </div>
      </div>
    </div>

    <UiEmptyState
      v-else-if="!loading"
      title="Belum ada donatur"
      description="Jadilah yang pertama berdonasi"
    />

    <div v-if="hasMore" class="px-4 mt-4">
      <UiButton variant="secondary" size="lg" :loading="loading" @click="loadMore">
        Muat Lebih Banyak
      </UiButton>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Donor } from '~/types/api';
import { formatRupiah, formatRelativeDate } from '~/utils/formatters';

const props = defineProps<{ campaignSlug: string }>();

const api = useApiClient();

const { items, loading, hasMore, loadMore } = usePagination<Donor>(async (page) => {
  const res = await api.get<Donor[]>(`/campaigns/${props.campaignSlug}/donations`, { page });
  return { data: res.data, meta: res.meta! };
});

// function displayName(donor: Donor): string {
//   return donor.is_anonymous ? 'Anonim' : donor.donor_name;
// }

onMounted(() => loadMore());
</script>
