export const useSiteSettings = () => {
  const api = useApiClient();

  return useAsyncData('site-settings', async () => {
    const res = await api.get('/settings');
    return res.data;
  });
};