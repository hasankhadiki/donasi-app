import { defineStore } from "pinia";
import { useAuthStore } from "~/stores/auth";
import type { CampaignListItem } from "~/types/api";

const FEE_PERCENTAGE = 0.05;

export const useDonationStore = defineStore("donation", () => {
  const authStore = useAuthStore();

  const campaign = ref<CampaignListItem | null>(null);
  const amount = ref(0);
  const paymentMethod = ref<"midtrans" | "manual_transfer">("midtrans");
  const coverFee = ref(false);
  const isAnonymous = ref(false);
  const message = ref("");
  const donorName = ref("");
  const donorPhone = ref("");
  const donorEmail = ref("");
  const donorPrayer = ref("");
  const currentStep = ref(1);

  const isGuest = computed(() => !authStore.isLoggedIn);
  const feeAmount = computed(() =>
    coverFee.value ? Math.round(amount.value * FEE_PERCENTAGE) : 0
  );
  const totalAmount = computed(() => amount.value + feeAmount.value);

  const totalSteps = computed(() => (isGuest.value ? 5 : 4));

  function setAmount(val: number) {
    amount.value = val;
  }

  function setMethod(val: "midtrans" | "manual_transfer") {
    paymentMethod.value = val;
  }

  function setCampaign(val: CampaignListItem) {
    campaign.value = val;
  }

  function nextStep() {
    if (currentStep.value < totalSteps.value) {
      currentStep.value++;
    }
  }

  function prevStep() {
    if (currentStep.value > 1) {
      currentStep.value--;
    }
  }

  function reset() {
    campaign.value = null;
    amount.value = 0;
    paymentMethod.value = "midtrans";
    coverFee.value = false;
    isAnonymous.value = false;
    message.value = "";
    donorName.value = "";
    donorPhone.value = "";
    donorPrayer.value = "";
    donorEmail.value = "";
    currentStep.value = 1;
  }

  return {
    campaign,
    amount,
    paymentMethod,
    coverFee,
    isAnonymous,
    message,
    donorName,
    donorPhone,
    donorPrayer,
    donorEmail,
    currentStep,
    isGuest,
    feeAmount,
    totalAmount,
    totalSteps,
    setAmount,
    setMethod,
    setCampaign,
    nextStep,
    prevStep,
    reset,
  };
});
