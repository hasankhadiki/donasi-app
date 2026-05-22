import { useAuthStore } from "~/stores/auth";

export default defineNuxtRouteMiddleware(() => {
  if (import.meta.server) return;

  const auth = useAuthStore();
  auth.hydrateFromStorage();

  if (auth.accessToken) {
    return navigateTo("/");
  }
});
