import { defineStore } from "pinia";
import type { User, LoginResponse, RegisterResponse, ApiResponse } from "~/types/api";

const TOKEN_KEY = "donasi_access_token";
const REFRESH_KEY = "donasi_refresh_token";

export const useAuthStore = defineStore("auth", () => {
  const user = ref<User | null>(null);
  const accessToken = ref<string | null>(null);
  const refreshToken = ref<string | null>(null);

  const isLoggedIn = computed(() => !!accessToken.value && !!user.value);
  const userName = computed(() => user.value?.name ?? "");

  function hydrateFromStorage() {
    if (!import.meta.client) return;
    accessToken.value = localStorage.getItem(TOKEN_KEY);
    refreshToken.value = localStorage.getItem(REFRESH_KEY);
  }

  function persistTokens(access: string, refresh: string) {
    accessToken.value = access;
    refreshToken.value = refresh;
    localStorage.setItem(TOKEN_KEY, access);
    localStorage.setItem(REFRESH_KEY, refresh);
  }

  function clearAuth() {
    user.value = null;
    accessToken.value = null;
    refreshToken.value = null;
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(REFRESH_KEY);
  }

  async function login(phone_number: string, password: string) {
    const { $api } = useNuxtApp();
    const res = await $api<ApiResponse<LoginResponse>>(
      `/auth/login`,
      {
        method: "POST",
        body: { phone_number, password },
        headers: { Accept: "application/json" },
      }
    );

    user.value = res.data.user;
    persistTokens(res.data.access_token, res.data.refresh_token);
    return res;
  }

  async function register(body: Record<string, string>) {
    const { $api } = useNuxtApp();
    const res = await $api<ApiResponse<RegisterResponse>>(
      `/auth/register`,
      { method: "POST", body, headers: { Accept: "application/json" } }
    );

    user.value = res.data.user;
    persistTokens(res.data.token, res.data.token);
    return res;
  }

  async function refreshAuth(): Promise<boolean> {
    if (!refreshToken.value) return false;

    try {
      const { $api } = useNuxtApp();
      const res = await $api<ApiResponse<{ access_token: string; refresh_token: string }>>(
        `/auth/refresh`,
        {
          method: "POST",
          headers: {
            Authorization: `Bearer ${refreshToken.value}`,
            Accept: "application/json",
          },
        }
      );

      persistTokens(res.data.access_token, res.data.refresh_token);
      return true;
    } catch {
      clearAuth();
      return false;
    }
  }

  async function fetchUser() {
    if (!accessToken.value) return;

    try {
      const { $api } = useNuxtApp();
      const res = await $api<ApiResponse<User>>(
        `/auth/me`,
        {
          headers: { Authorization: `Bearer ${accessToken.value}` },
        }
      );
      user.value = res.data;
    } catch {
      const refreshed = await refreshAuth();
      if (!refreshed) clearAuth();
    }
  }

  function logout() {
    const { $api } = useNuxtApp();
    if (accessToken.value) {
      $api(`/auth/logout`, {
        method: "POST",
        headers: { Authorization: `Bearer ${accessToken.value}` },
      }).catch(() => {});
    }
    clearAuth();
    navigateTo("/login");
  }

  return {
    user,
    accessToken,
    refreshToken,
    isLoggedIn,
    userName,
    hydrateFromStorage,
    login,
    register,
    refreshAuth,
    fetchUser,
    logout,
    clearAuth,
  };
});
