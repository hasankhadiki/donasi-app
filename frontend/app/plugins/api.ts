import { ofetch } from "ofetch";
import { he } from "zod/locales";
import { useAuthStore } from "~/stores/auth";

let isRefreshing = false;
let pendingRequests: Array<() => void> = [];

function onRefreshed() {
  pendingRequests.forEach((cb) => cb());
  pendingRequests = [];
}

export default defineNuxtPlugin(() => {
  const config = useRuntimeConfig();
  const toast = useToast();

  const api = ofetch.create({
    baseURL: config.public.apiBase as string,

    onRequest({ options }) {
      const headers = new Headers(options.headers as HeadersInit);
      headers.set("Accept", "application/json");
      headers.set("X-API-KEY", config.public.apiKey as string);

      const auth = useAuthStore();
      if (auth.accessToken) {
        headers.set("Authorization", `Bearer ${auth.accessToken}`);
      }

      options.headers = headers;
    },

    async onResponseError({ response, request, options }) {
      const status = response.status;
      const auth = useAuthStore();

      if (status === 401 && auth.refreshToken) {
        if (!isRefreshing) {
          isRefreshing = true;
          const success = await auth.refreshAuth();
          isRefreshing = false;

          if (success) {
            onRefreshed();
            return api(request as string, options as any);
          }

          auth.clearAuth();
          navigateTo("/login");
          return;
        }

        return new Promise<void>((resolve) => {
          pendingRequests.push(() => {
            resolve(api(request as string, options as any) as any);
          });
        });
      }

      if (status === 422 || status === 404) return;

      if (status >= 500) {
        toast.error("Terjadi kesalahan server. Coba lagi nanti.");
      }
    },
  });

  return { provide: { api } };
});
