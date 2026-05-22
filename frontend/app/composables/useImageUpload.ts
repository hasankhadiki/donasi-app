import { isValidFileSize, isValidImageType } from "~/utils/validators";

interface ImageUploadConfig {
  maxSize?: number;
  acceptedTypes?: string[];
}

export function useImageUpload(config: ImageUploadConfig = {}) {
  const { maxSize = 2 * 1024 * 1024, acceptedTypes } = config;

  const file = ref<File | null>(null);
  const preview = ref<string | null>(null);
  const loading = ref(false);
  const error = ref<string | null>(null);

  function selectFile(event: Event) {
    const input = event.target as HTMLInputElement;
    const selected = input.files?.[0];

    if (!selected) return;

    error.value = null;

    if (!isValidFileSize(selected.size)) {
      error.value = `File terlalu besar. Maks ${Math.round(maxSize / 1024 / 1024)}MB`;
      return;
    }

    if (!isValidImageType(selected.type)) {
      error.value = "Format file harus JPG atau PNG";
      return;
    }

    file.value = selected;

    const reader = new FileReader();
    reader.onload = (e) => {
      preview.value = e.target?.result as string;
    };
    reader.readAsDataURL(selected);
  }

  async function upload(endpoint: string): Promise<any> {
    if (!file.value) {
      error.value = "Pilih file terlebih dahulu";
      return null;
    }

    loading.value = true;
    error.value = null;

    try {
      const { upload: apiUpload } = useApiClient();
      const formData = new FormData();
      formData.append("bukti_transfer", file.value);
      return await apiUpload(endpoint, formData);
    } catch (e: any) {
      error.value = e?.response?._data?.message ?? "Gagal mengunggah file";
      return null;
    } finally {
      loading.value = false;
    }
  }

  function reset() {
    file.value = null;
    preview.value = null;
    loading.value = false;
    error.value = null;
  }

  return {
    file: readonly(file),
    preview: readonly(preview),
    loading: readonly(loading),
    error: readonly(error),
    selectFile,
    upload,
    reset,
  };
}
