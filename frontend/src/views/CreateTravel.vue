<script setup lang="ts">
import { useRouter } from 'vue-router';
import { useTravelStore } from '../stores/travel';
import TravelRequestForm from '../components/TravelRequestForm.vue';

const router = useRouter();
const travelStore = useTravelStore();

const handleSubmit = async (data: { destination: string; departure_date: string; return_date: string }) => {
  try {
    await travelStore.createRequest(data);
    router.push('/');
  } catch (error) {
    // Error is handled by the store and displayed in the form
  }
};

const handleCancel = () => {
  router.back();
};
</script>

<template>
  <div class="max-w-2xl mx-auto">
    <div class="md:flex md:items-center md:justify-between mb-6">
      <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-zinc-900 sm:truncate sm:text-3xl sm:tracking-tight">
          Novo Pedido de Viagem
        </h2>
      </div>
    </div>

    <div class="bg-white shadow-sm ring-1 ring-zinc-900/5 sm:rounded-xl md:col-span-2">
      <TravelRequestForm
        :loading="travelStore.loading"
        :error="travelStore.error"
        @submit="handleSubmit"
        @cancel="handleCancel"
      />
    </div>
  </div>
</template>
