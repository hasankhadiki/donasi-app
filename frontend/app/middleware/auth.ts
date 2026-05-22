import { useAuthStore } from "~/stores/auth";

export default defineNuxtRouteMiddleware((to) => {
  if (import.meta.server) return;

  const auth = useAuthStore();
  auth.hydrateFromStorage();

  if (!auth.accessToken) {
    return navigateTo({
      path: "/login",
      query: { redirect: to.fullPath },
    });
  }
});
