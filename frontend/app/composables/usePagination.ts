import type { PaginationMeta } from "~/types/api";

interface PaginationResult<T> {
  data: T[];
  meta: PaginationMeta;
}

export function usePagination<T>(
  fetcher: (page: number) => Promise<PaginationResult<T>>
) {
  const items = ref<T[]>([]) as Ref<T[]>;
  const loading = ref(false);
  const error = ref<string | null>(null);
  const page = ref(0);
  const hasMore = ref(true);

  async function loadMore() {
    if (loading.value || !hasMore.value) return;

    loading.value = true;
    error.value = null;

    try {
      const result = await fetcher(page.value + 1);
      items.value = [...items.value, ...result.data];
      page.value = result.meta.current_page;
      hasMore.value = result.meta.current_page < result.meta.last_page;
    } catch (e: any) {
      error.value = e?.message ?? "Gagal memuat data";
    } finally {
      loading.value = false;
    }
  }

  async function reset() {
    items.value = [];
    page.value = 0;
    hasMore.value = true;
    error.value = null;
    await loadMore();
  }

  return {
    items: readonly(items),
    loading: readonly(loading),
    error: readonly(error),
    hasMore: readonly(hasMore),
    loadMore,
    reset,
  };
}
