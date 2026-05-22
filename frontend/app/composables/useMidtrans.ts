type SnapStatus = "success" | "pending" | "error" | "closed";

interface SnapResult {
  status: SnapStatus;
  result?: any;
}

let scriptLoaded = false;
let scriptLoading: Promise<void> | null = null;

function loadScript(url: string): Promise<void> {
  if (scriptLoaded) return Promise.resolve();

  if (scriptLoading) return scriptLoading;

  scriptLoading = new Promise((resolve, reject) => {
    const script = document.createElement("script");
    script.src = url;
    script.setAttribute("data-client-key", useRuntimeConfig().public.midtransClientKey as string);
    script.onload = () => {
      scriptLoaded = true;
      resolve();
    };
    script.onerror = () => reject(new Error("Gagal memuat Midtrans"));
    document.head.appendChild(script);
  });

  return scriptLoading;
}

export function useMidtrans() {
  const config = useRuntimeConfig();

  async function pay(snapToken: string): Promise<SnapResult> {
    await loadScript(config.public.midtransSnapUrl as string);

    return new Promise((resolve) => {
      (window as any).snap.pay(snapToken, {
        onSuccess(result: any) {
          resolve({ status: "success", result });
        },
        onPending(result: any) {
          resolve({ status: "pending", result });
        },
        onError(result: any) {
          resolve({ status: "error", result });
        },
        onClose() {
          resolve({ status: "closed" });
        },
      });
    });
  }

  return { pay };
}
