<script setup lang="ts">
import { computed } from 'vue';
import { useAuthStore } from '../stores/auth';
import type { TravelRequest, TravelRequestStatus } from '../api/types';
import { CheckCircle, XCircle } from 'lucide-vue-next';

const props = defineProps<{
  travel: TravelRequest;
  disabled?: boolean;
}>();

const emit = defineEmits<{
  (e: 'update-status', id: number, status: TravelRequestStatus): void;
}>();

const authStore = useAuthStore();

const canApprove = computed(() => {
  return authStore.isAdmin && props.travel.status === 'requested';
});

const canCancel = computed(() => {
  if (props.travel.status !== 'requested') return false;
  
  // Can cancel if admin OR if the user is the owner of the request
  const ownerId = props.travel.user?.id || props.travel.user_id;
  const isOwner = authStore.user?.id && ownerId === authStore.user.id;
  
  return authStore.isAdmin || isOwner;
});

const handleApprove = () => {
  if (!canApprove.value || props.disabled) return;
  emit('update-status', props.travel.id, 'approved');
};

const handleCancel = () => {
  if (!canCancel.value || props.disabled) return;
  emit('update-status', props.travel.id, 'canceled');
};
</script>

<template>
  <div class="flex justify-end space-x-2">
    <button
      v-if="canApprove"
      @click="handleApprove"
      :disabled="disabled"
      class="text-green-600 hover:text-green-900 flex items-center disabled:opacity-50 disabled:cursor-not-allowed"
      title="Aprovar"
    >
      <CheckCircle class="h-5 w-5" />
    </button>
    <button
      v-if="canCancel"
      @click="handleCancel"
      :disabled="disabled"
      class="text-red-600 hover:text-red-900 flex items-center disabled:opacity-50 disabled:cursor-not-allowed"
      title="Cancelar"
    >
      <XCircle class="h-5 w-5" />
    </button>
  </div>
</template>
