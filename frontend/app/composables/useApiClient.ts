import type { ApiResponse } from "~/types/api";

export function useApiClient() {
  const { $api } = useNuxtApp();

  async function get<T>(url: string, params?: Record<string, any>) {
    return $api<ApiResponse<T>>(url, { method: "GET", params });
  }

  async function post<T>(url: string, body?: Record<string, any>) {
    return $api<ApiResponse<T>>(url, { method: "POST", body });
  }

  async function put<T>(url: string, body?: Record<string, any>) {
    return $api<ApiResponse<T>>(url, { method: "PUT", body });
  }

  async function del<T>(url: string) {
    return $api<ApiResponse<T>>(url, { method: "DELETE" });
  }

  async function upload<T>(url: string, formData: FormData) {
    return $api<ApiResponse<T>>(url, { method: "POST", body: formData });
  }

  return { get, post, put, del, upload };
}
