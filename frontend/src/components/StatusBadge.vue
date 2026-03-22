<script setup lang="ts">
import { computed } from 'vue';
import type { TravelRequestStatus } from '../api/types';

const props = defineProps<{
  status: TravelRequestStatus;
}>();

const badgeClass = computed(() => {
  const classes: Record<TravelRequestStatus, string> = {
    requested: 'bg-yellow-100 text-yellow-800',
    approved: 'bg-green-100 text-green-800',
    canceled: 'bg-red-100 text-red-800'
  };
  return classes[props.status] || 'bg-zinc-100 text-zinc-800';
});

const label = computed(() => {
  const labels: Record<TravelRequestStatus, string> = {
    requested: 'Solicitado',
    approved: 'Aprovado',
    canceled: 'Cancelado'
  };
  return labels[props.status] || props.status;
});
</script>

<template>
  <span :class="['inline-flex rounded-full px-2 text-xs font-semibold leading-5', badgeClass]">
    {{ label }}
  </span>
</template>
