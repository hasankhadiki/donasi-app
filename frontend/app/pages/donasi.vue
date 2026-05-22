<template>
  <div>
    <LayoutBackHeader title="Donasi" />

    <div class="px-4 py-5">

      <!-- STEP INDICATOR -->
      <div v-if="totalSteps > 1" class="flex items-center gap-1 mb-6">
        <div v-for="step in totalSteps" :key="step" class="h-1 flex-1 rounded-full transition-colors"
          :class="step <= currentStep ? 'bg-amber-600' : 'bg-slate-200'" />
      </div>

      <!-- LOADING -->
      <div v-if="loading" class="flex justify-center py-12">
        <UiSpinner size="lg" />
      </div>

      <!-- FORM FLOW -->
      <template v-else>

        <!-- STEP 1 - PAYMENT METHOD (jika diperlukan) -->
        <DonationPaymentMethodPicker v-if="currentStep === 1 && showPaymentStep" @next="nextStep" />

        <!-- STEP 2 - AMOUNT (khusus campaign) -->
        <DonationAmountOptions v-else-if="currentStep === amountStep" @next="nextStep" />

        <!-- STEP FINAL - SUMMARY -->
        <DonationSummary v-else-if="currentStep === totalSteps" :loading="submitting" @submit="handleSubmit" />

      </template>
    </div>
  </div>
</template>

<script setup lang="ts">
import type {
  CampaignDetail,
  DonationCreateResponse,
  ApiResponse
} from "~/types/api";

const { $api } = useNuxtApp();
const route = useRoute();
const toast = useToast();
const { post } = useApiClient();
const store = useDonationStore();
const settingsStore = useSettingsStore();

console.log("Initial payment method in store:", store.paymentMethod)

const loading = ref(true);
const submitting = ref(false);

const campaign = ref<CampaignDetail | null>(null);
const midtransEnabled = settingsStore.data?.midtrans_is_enabled === 'true';

const paymentMethod = ref<'midtrans' | 'manual_transfer'>('manual_transfer');

const currentStep = ref(1);
const totalSteps = ref(1);

const isFromCampaign = computed(() => !!route.query.campaign);

const showPaymentStep = computed(() => {
  return midtransEnabled;
});

const amountStep = computed(() => {
  if (!isFromCampaign.value) return 0;
  return showPaymentStep.value ? 2 : 1;
});

function calculateSteps() {
  if (isFromCampaign.value) {
    totalSteps.value = showPaymentStep.value ? 3 : 2;
  } else {
    totalSteps.value = showPaymentStep.value ? 2 : 1;
  }
}

function nextStep() {
  if (currentStep.value < totalSteps.value) {
    currentStep.value++;
  }
}

onMounted(async () => {
  try {
    // Jika midtrans mati → auto manual
    if (!midtransEnabled) {
      paymentMethod.value = 'manual_transfer';
    }

    // Jika ada campaign
    const slug = route.query.campaign as string;

    if (slug) {
      const res = await $api<ApiResponse<CampaignDetail>>(
        `/campaigns/${slug}`
      );
      campaign.value = res.data;
    }
    store.setMethod(paymentMethod.value);

    calculateSteps();
  } catch (err) {
    toast.error("Gagal memuat data");
  } finally {
    loading.value = false;
  }
});

async function handleSubmit() {
  submitting.value = true;

  try {
    const payload = {
      campaign_id: campaign.value?.id,
      amount: store.amount,
      payment_method: paymentMethod.value,
      is_anonymous: store.isAnonymous,
      donor_name: store.donorName,
      donor_phone: store.donorPhone,
      message: store.donorPrayer,
    };

    const endpoint = store.isGuest ? "/donations/guest" : "/donations";
    const res = await post<DonationCreateResponse>(endpoint, payload);

    const donation = res.data.donation;

    // MIDTRANS
    if (paymentMethod.value === "midtrans" && res.data.snap_token) {
      await navigateTo(
        `/payment/midtrans?token=${res.data.snap_token}&id=${donation.id}`
      );
    } else {
      // TRANSFER MANUAL
      await navigateTo(`/payment/transfer?id=${donation.id}`);
    }

  } catch (err: any) {
    toast.error(
      err?.response?._data?.message ?? "Gagal membuat donasi"
    );
  } finally {
    submitting.value = false;
  }
}

</script>