export default defineNuxtPlugin((nuxtApp) => {
  const toast = useToast();

  nuxtApp.vueApp.config.errorHandler = (err) => {
    if (err instanceof Error) {
      if (err.message.includes("fetch")) {
        toast.error("Koneksi terputus. Periksa jaringan Anda.");
        return;
      }
      console.error("[App Error]", err.message);
    }
  };
});
