<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { useTravelStore } from '../stores/travel';
import type { TravelRequestStatus } from '../api/types';
import { Search } from 'lucide-vue-next';
import TravelRequestTable from '../components/TravelRequestTable.vue';

const travelStore = useTravelStore();

const filters = ref({
  status: '' as TravelRequestStatus | '',
  destination: '',
  period_start: '',
  period_end: '',
});

const updatingId = ref<number | null>(null);

const fetchRequests = (page: number = 1) => {
  const activeFilters = { ...filters.value };
  if ((activeFilters.period_start && !activeFilters.period_end) || (!activeFilters.period_start && activeFilters.period_end)) {
    return;
  }
  
  const cleanFilters = Object.fromEntries(
    Object.entries(activeFilters).filter(([_, v]) => v !== '')
  );
  
  travelStore.fetchRequests(page, cleanFilters);
};

onMounted(() => {
  fetchRequests(1);
});

let timeout: any;
watch(
  () => [
    filters.value.status,
    filters.value.destination,
    filters.value.period_start,
    filters.value.period_end
  ],
  () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
      fetchRequests(1);
    }, 500);
  }
);

const getStatusLabel = (status: TravelRequestStatus) => {
  const labels: Record<TravelRequestStatus, string> = {
    requested: 'Solicitado',
    approved: 'Aprovado',
    canceled: 'Cancelado'
  };
  return labels[status] || status;
};

const handleUpdateStatus = async (id: number, status: TravelRequestStatus) => {
  if (confirm(`Tem certeza que deseja marcar este pedido como ${getStatusLabel(status).toLowerCase()}?`)) {
    try {
      updatingId.value = id;
      await travelStore.updateStatus(id, status);
    } finally {
      updatingId.value = null;
    }
  }
};

const changePageFromUrl = (url: string | null) => {
  if (!url) return;
  try {
    const urlObj = new URL(url);
    const page = urlObj.searchParams.get('page');
    if (page) {
      fetchRequests(parseInt(page));
    }
  } catch (e) {
    const match = url.match(/page=(\d+)/);
    if (match) {
      fetchRequests(parseInt(match[1]));
    }
  }
};

const handleLoadMore = () => {
  const activeFilters = { ...filters.value };
  if ((activeFilters.period_start && !activeFilters.period_end) || (!activeFilters.period_start && activeFilters.period_end)) {
    return;
  }
  
  const cleanFilters = Object.fromEntries(
    Object.entries(activeFilters).filter(([_, v]) => v !== '')
  );
  
  travelStore.loadMore(cleanFilters);
};
</script>

<template>
  <div>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold text-zinc-900">Pedidos de Viagem</h1>
        <p class="mt-2 text-sm text-zinc-700">
          Uma lista de todos os pedidos de viagem associados a você.
        </p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <router-link
          to="/travels/new"
          class="inline-flex items-center justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
        >
          Novo Pedido
        </router-link>
      </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-y-4 sm:grid-cols-4 sm:gap-x-4 bg-white p-4 rounded-lg shadow-sm border border-zinc-200">
      <div>
        <label for="destination" class="block text-sm font-medium text-zinc-700">Destino</label>
        <div class="mt-1 relative rounded-md shadow-sm">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <Search class="h-4 w-4 text-zinc-400" />
          </div>
          <input
            type="text"
            id="destination"
            v-model="filters.destination"
            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-zinc-300 rounded-md"
            placeholder="Buscar destino..."
          />
        </div>
      </div>
      <div>
        <label for="status" class="block text-sm font-medium text-zinc-700">Status</label>
        <select
          id="status"
          v-model="filters.status"
          class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-zinc-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
        >
          <option value="">Todos</option>
          <option value="requested">Solicitado</option>
          <option value="approved">Aprovado</option>
          <option value="canceled">Cancelado</option>
        </select>
      </div>
      <div>
        <label for="period_start" class="block text-sm font-medium text-zinc-700">Data Início</label>
        <input
          type="date"
          id="period_start"
          v-model="filters.period_start"
          class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-zinc-300 rounded-md"
        />
      </div>
      <div>
        <label for="period_end" class="block text-sm font-medium text-zinc-700">Data Fim</label>
        <input
          type="date"
          id="period_end"
          v-model="filters.period_end"
          class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-zinc-300 rounded-md"
        />
      </div>
    </div>

    <div class="mt-8 flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <TravelRequestTable
            :requests="travelStore.requests?.data || []"
            :meta="travelStore.requests?.meta"
            :loading="travelStore.loading"
            :error="travelStore.error"
            :updatingId="updatingId"
            @update-status="handleUpdateStatus"
            @change-page="handleLoadMore"
          />
        </div>
      </div>
    </div>
  </div>
</template>
