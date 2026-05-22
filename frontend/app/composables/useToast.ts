type ToastType = "success" | "error" | "warning" | "info";

interface Toast {
  id: number;
  message: string;
  type: ToastType;
}

let nextId = 0;
const toasts = ref<Toast[]>([]);

export function useToast() {
  function show(message: string, type: ToastType = "info", duration = 4000) {
    const id = nextId++;
    toasts.value.push({ id, message, type });

    if (duration > 0) {
      setTimeout(() => remove(id), duration);
    }
  }

  function remove(id: number) {
    toasts.value = toasts.value.filter((t) => t.id !== id);
  }

  function success(message: string) {
    show(message, "success");
  }

  function error(message: string) {
    show(message, "error", 6000);
  }

  function warning(message: string) {
    show(message, "warning");
  }

  return { toasts: readonly(toasts), show, remove, success, error, warning };
}
