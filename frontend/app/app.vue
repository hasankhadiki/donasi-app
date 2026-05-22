<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
  <LayoutToastContainer />
</template>

<script setup lang="ts">
import { useAuthStore } from "~/stores/auth";

const auth = useAuthStore();
const settingsStore = useSettingsStore();

onMounted(() => {
  settingsStore.fetchSettings();
  auth.hydrateFromStorage();
  if (auth.accessToken) {
    auth.fetchUser();
  }
});

useHead(() => ({
  link: settingsStore.data?.site_favicon
    ? [
        {
          rel: 'icon',
          type: 'image/png',
          href: settingsStore.data.site_favicon,
        }
      ]
    : [],
  title: settingsStore.data?.site_name,
  meta: [
    {
      name: 'description',
      content: settingsStore.data?.site_description,
    },
  ],
}));
</script>
