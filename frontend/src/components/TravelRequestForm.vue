<script setup lang="ts">
import { ref, computed } from 'vue';
import { Loader2 } from 'lucide-vue-next';

const props = defineProps<{
  loading?: boolean;
  error?: string | null;
}>();

const emit = defineEmits<{
  (e: 'submit', data: { destination: string; departure_date: string; return_date: string }): void;
  (e: 'cancel'): void;
}>();

const destination = ref('');
const departureDate = ref('');
const returnDate = ref('');

const today = new Date().toISOString().split('T')[0];

const isFormValid = computed(() => {
  return (
    destination.value && 
    departureDate.value && 
    returnDate.value && 
    departureDate.value >= today && 
    returnDate.value >= departureDate.value
  );
});

const handleSubmit = () => {
  if (!isFormValid.value || props.loading) return;
  emit('submit', {
    destination: destination.value,
    departure_date: departureDate.value,
    return_date: returnDate.value,
  });
};
</script>

<template>
  <form @submit.prevent="handleSubmit" class="px-4 py-6 sm:p-8">
    <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
      
      <div class="sm:col-span-6">
        <label for="destination" class="block text-sm font-medium leading-6 text-zinc-900">Destino</label>
        <div class="mt-2">
          <input
            type="text"
            id="destination"
            v-model="destination"
            required
            maxlength="255"
            placeholder="Ex: São Paulo, SP"
            class="block w-full rounded-md border-0 py-1.5 text-zinc-900 shadow-sm ring-1 ring-inset ring-zinc-300 placeholder:text-zinc-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6"
          />
        </div>
      </div>

      <div class="sm:col-span-3">
        <label for="departureDate" class="block text-sm font-medium leading-6 text-zinc-900">Data de Partida</label>
        <div class="mt-2">
          <input
            type="date"
            id="departureDate"
            v-model="departureDate"
            :min="today"
            required
            class="block w-full rounded-md border-0 py-1.5 text-zinc-900 shadow-sm ring-1 ring-inset ring-zinc-300 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6"
          />
        </div>
      </div>

      <div class="sm:col-span-3">
        <label for="returnDate" class="block text-sm font-medium leading-6 text-zinc-900">Data de Retorno</label>
        <div class="mt-2">
          <input
            type="date"
            id="returnDate"
            v-model="returnDate"
            :min="departureDate || today"
            required
            class="block w-full rounded-md border-0 py-1.5 text-zinc-900 shadow-sm ring-1 ring-inset ring-zinc-300 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6"
          />
        </div>
      </div>
    </div>

    <div v-if="error" class="mt-6 rounded-md bg-red-50 p-4">
      <div class="flex">
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">
            {{ error }}
          </h3>
        </div>
      </div>
    </div>

    <div class="mt-8 flex items-center justify-end gap-x-6">
      <button 
        type="button" 
        @click="emit('cancel')" 
        class="text-sm font-semibold leading-6 text-zinc-900 hover:text-zinc-700"
      >
        Cancelar
      </button>
      <button
        type="submit"
        :disabled="!isFormValid || loading"
        class="rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:opacity-50 disabled:cursor-not-allowed flex items-center"
      >
        <Loader2 v-if="loading" class="animate-spin -ml-1 mr-2 h-4 w-4" />
        Salvar Pedido
      </button>
    </div>
  </form>
</template>
