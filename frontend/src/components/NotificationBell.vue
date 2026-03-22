<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { useNotificationStore } from '../stores/notification';
import { Bell } from 'lucide-vue-next';
import { onClickOutside } from '@vueuse/core';

const notificationStore = useNotificationStore();
const isOpen = ref(false);
const dropdownRef = ref<HTMLElement | null>(null);

onClickOutside(dropdownRef, () => {
  isOpen.value = false;
});

const toggleDropdown = () => {
  isOpen.value = !isOpen.value;
  if (isOpen.value && notificationStore.notifications.length === 0) {
    notificationStore.fetchNotifications();
  }
};

const handleNotificationClick = (id: string) => {
  notificationStore.markAsRead(id);
};

const formatDate = (dateStr: string) => {
  const date = new Date(dateStr);
  return new Intl.DateTimeFormat('pt-BR', {
    day: '2-digit',
    month: 'short',
    hour: '2-digit',
    minute: '2-digit'
  }).format(date);
};

const handleVisibilityChange = () => {
  if (document.hidden) {
    notificationStore.stopPolling();
  } else {
    notificationStore.startPolling(15000);
  }
};

onMounted(async () => {
  await notificationStore.fetchNotifications(true);
  notificationStore.startPolling(15000);
  document.addEventListener('visibilitychange', handleVisibilityChange);
});

onBeforeUnmount(() => {
  notificationStore.stopPolling();
  document.removeEventListener('visibilitychange', handleVisibilityChange);
});
</script>

<template>
  <div class="relative ml-3" ref="dropdownRef">
    <button
      type="button"
      @click="toggleDropdown"
      class="relative rounded-full bg-white p-1 text-zinc-400 hover:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
    >
      <span class="absolute -inset-1.5" />
      <span class="sr-only">Ver notificações</span>
      <Bell class="h-6 w-6" aria-hidden="true" />
      
      <span 
        v-if="notificationStore.unreadCount > 0"
        class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-600 rounded-full"
      >
        {{ notificationStore.unreadCount > 99 ? '99+' : notificationStore.unreadCount }}
      </span>
    </button>

    <transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="transform opacity-0 scale-95"
      enter-to-class="transform opacity-100 scale-100"
      leave-active-class="transition ease-in duration-75"
      leave-from-class="transform opacity-100 scale-100"
      leave-to-class="transform opacity-0 scale-95"
    >
      <div
        v-if="isOpen"
        class="absolute right-0 z-10 mt-2 w-80 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden"
      >
        <div class="px-4 py-3 border-b border-zinc-100 flex justify-between items-center bg-zinc-50">
          <h3 class="text-sm font-semibold text-zinc-900">Notificações</h3>
          <span class="text-xs text-zinc-500">{{ notificationStore.unreadCount }} não lidas</span>
        </div>

        <div class="max-h-96 overflow-y-auto">
          <div v-if="notificationStore.loading && notificationStore.notifications.length === 0" class="p-4 text-center text-sm text-zinc-500">
            Carregando...
          </div>
          
          <div v-else-if="notificationStore.notifications.length === 0" class="p-8 text-center text-sm text-zinc-500 flex flex-col items-center">
            <Bell class="h-8 w-8 text-zinc-300 mb-2" />
            Nenhuma notificação no momento.
          </div>

          <div v-else class="divide-y divide-zinc-100">
            <button
              v-for="notification in notificationStore.sortedNotifications"
              :key="notification.id"
              @click="handleNotificationClick(notification.id)"
              :class="[
                'w-full text-left px-4 py-3 hover:bg-zinc-50 transition-colors duration-150 relative flex flex-col',
                notification.read_at === null ? 'bg-blue-50/30' : 'bg-white'
              ]"
            >
              <span 
                v-if="notification.read_at === null" 
                class="absolute left-2 top-4 h-2 w-2 rounded-full bg-blue-600"
              ></span>
              
              <div class="pl-3">
                <p 
                  :class="[
                    'text-sm text-zinc-800 line-clamp-2',
                    notification.read_at === null ? 'font-medium' : 'font-normal'
                  ]"
                >
                  {{ notification.data?.message || 'Nova notificação' }}
                </p>
                <p class="mt-1 text-xs text-zinc-500">
                  {{ formatDate(notification.created_at) }}
                </p>
              </div>
            </button>
            
            <div v-if="notificationStore.hasMorePages" class="p-2">
              <button
                @click="notificationStore.loadNextPage()"
                :disabled="notificationStore.loading"
                class="w-full py-2 text-sm text-blue-600 font-medium hover:bg-blue-50 rounded-md transition-colors disabled:opacity-50 flex justify-center items-center"
              >
                <span v-if="notificationStore.loading">Carregando...</span>
                <span v-else>Carregar mais antigas</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>
