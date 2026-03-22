<script setup lang="ts">
import type { TravelRequest, TravelRequestStatus, PaginatedResponse } from '../api/types';
import TravelRequestRow from './TravelRequestRow.vue';
import LoadingSpinner from './LoadingSpinner.vue';

defineProps<{
  requests: TravelRequest[];
  meta?: PaginatedResponse<TravelRequest>['meta'];
  loading?: boolean;
  error?: string | null;
  updatingId?: number | null;
}>();

const emit = defineEmits<{
  (e: 'update-status', id: number, status: TravelRequestStatus): void;
  (e: 'change-page', url: string | null): void;
}>();
</script>

<template>
  <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
    <div v-if="loading && requests.length === 0" class="flex justify-center p-12 bg-white">
      <LoadingSpinner size="md" />
    </div>

    <div v-else-if="error" class="p-6 bg-white text-center text-red-600">
      {{ error }}
    </div>

    <div v-else-if="requests.length === 0" class="p-12 bg-white text-center text-zinc-500">
      Nenhum pedido de viagem encontrado com os filtros atuais.
    </div>

    <table v-else class="min-w-full divide-y divide-zinc-300">
      <thead class="bg-zinc-50">
        <tr>
          <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-zinc-900 sm:pl-6">ID</th>
          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900">Solicitante</th>
          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900">Destino</th>
          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900">Período</th>
          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900">Status</th>
          <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
            <span class="sr-only">Ações</span>
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-200 bg-white">
        <TravelRequestRow
          v-for="request in requests"
          :key="request.id"
          :travel="request"
          :disabled="updatingId === request.id || loading"
          @update-status="(id, status) => emit('update-status', id, status)"
        />
      </tbody>
    </table>

    <div v-if="meta && meta.current_page < meta.last_page" class="bg-white px-4 py-3 border-t border-zinc-200 text-center">
      <button
        type="button"
        @click="emit('change-page', null)"
        :disabled="loading"
        class="w-full sm:w-auto py-2 px-6 border border-zinc-300 rounded-md shadow-sm text-sm font-medium text-zinc-700 bg-white hover:bg-zinc-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
      >
        <span v-if="loading">Carregando...</span>
        <span v-else>Carregar Mais</span>
      </button>
    </div>
  </div>
</template>
