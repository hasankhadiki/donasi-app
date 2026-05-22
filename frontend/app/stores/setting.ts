import { defineStore } from "pinia";
import type { ApiResponse, Setting } from "~/types/api";

export const useSettingsStore = defineStore("settings", {
  state: () => ({
    data: null as any,
    loaded: false,
  }),

  actions: {
    async fetchSettings() {
      if (this.loaded) return;

      const { $api } = useNuxtApp();
      const res = await $api<ApiResponse<Setting>>("/settings");

      this.data = res.data;
      this.loaded = true;
    },
  },
});
