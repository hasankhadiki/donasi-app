interface PollingOptions<T> {
  interval?: number;
  maxAttempts?: number;
  shouldStop?: (data: T) => boolean;
}

export function usePolling<T>(
  fetcher: () => Promise<T>,
  options: PollingOptions<T> = {}
) {
  const { interval = 3000, maxAttempts = 60, shouldStop } = options;

  const data = ref<T | null>(null) as Ref<T | null>;
  const loading = ref(false);
  const attempts = ref(0);
  let timer: ReturnType<typeof setInterval> | null = null;

  async function poll() {
    loading.value = true;
    try {
      const result = await fetcher();
      data.value = result;
      attempts.value++;

      if (shouldStop?.(result) || attempts.value >= maxAttempts) {
        stop();
      }
    } catch {
      stop();
    }
  }

  function start() {
    attempts.value = 0;
    poll();
    timer = setInterval(poll, interval);
  }

  function stop() {
    loading.value = false;
    if (timer) {
      clearInterval(timer);
      timer = null;
    }
  }

  onBeforeUnmount(stop);

  return {
    data: readonly(data),
    loading: readonly(loading),
    attempts: readonly(attempts),
    start,
    stop,
  };
}
