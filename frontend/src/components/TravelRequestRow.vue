<script setup lang="ts">
import type { TravelRequest, TravelRequestStatus } from '../api/types';
import StatusBadge from './StatusBadge.vue';
import ActionButtons from './ActionButtons.vue';

defineProps<{
  travel: TravelRequest;
  disabled?: boolean;
}>();

const emit = defineEmits<{
  (e: 'update-status', id: number, status: TravelRequestStatus): void;
}>();

const formatDate = (dateStr: string) => {
  if (!dateStr) return '';
  const date = new Date(dateStr.includes('T') ? dateStr : `${dateStr}T00:00:00`);
  return date.toLocaleDateString('pt-BR');
};
</script>

<template>
  <tr>
    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-zinc-900 sm:pl-6">
      #{{ travel.id }}
    </td>
    <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500">
      {{ travel.requester_name }}
    </td>
    <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500">
      {{ travel.destination }}
    </td>
    <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500">
      {{ formatDate(travel.departure_date) }} - {{ formatDate(travel.return_date) }}
    </td>
    <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500">
      <StatusBadge :status="travel.status" />
    </td>
    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
      <ActionButtons 
        :travel="travel" 
        :disabled="disabled"
        @update-status="(id, status) => emit('update-status', id, status)" 
      />
    </td>
  </tr>
</template>
