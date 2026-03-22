import { defineStore } from 'pinia';
import { notificationsApi } from '../api/notifications';
import type { AppNotification } from '../api/types';

interface NotificationState {
  notifications: AppNotification[];
  currentPage: number;
  lastPage: number;
  loading: boolean;
  error: string | null;
  pollingInterval: number | null;
}

export const useNotificationStore = defineStore('notification', {
  state: (): NotificationState => ({
    notifications: [],
    currentPage: 1,
    lastPage: 1,
    loading: false,
    error: null,
    pollingInterval: null,
  }),
  
  getters: {
    unreadCount: (state) => {
      return state.notifications.filter((n) => n.read_at === null).length;
    },
    sortedNotifications: (state) => {
      // Sort by unread first, then by date descending
      return [...state.notifications].sort((a, b) => {
        if (a.read_at === null && b.read_at !== null) return -1;
        if (a.read_at !== null && b.read_at === null) return 1;
        return new Date(b.created_at).getTime() - new Date(a.created_at).getTime();
      });
    },
    hasMorePages: (state) => {
      return state.currentPage < state.lastPage;
    }
  },
  
  actions: {
    async fetchNotifications(showLoading = true, page: number = 1) {
      if (showLoading) this.loading = true;
      this.error = null;
      try {
        const response = await notificationsApi.fetchAll(page);
        
        if (page === 1) {
          this.notifications = response.data;
        } else {
          const existingIds = new Set(this.notifications.map(n => n.id));
          const newNotifications = response.data.filter((n: AppNotification) => !existingIds.has(n.id));
          this.notifications = [...this.notifications, ...newNotifications];
        }

        if (response.meta) {
          this.currentPage = response.meta.current_page || 1;
          this.lastPage = response.meta.last_page || 1;
        } else {
          this.currentPage = 1;
          this.lastPage = 1;
        }
      } catch (err: any) {
        this.error = err.response?.data?.message || 'Erro ao buscar notificações';
        console.error('Falha ao buscar notificações:', err);
      } finally {
        if (showLoading) this.loading = false;
      }
    },

    async loadNextPage() {
      if (this.hasMorePages && !this.loading) {
        await this.fetchNotifications(true, this.currentPage + 1);
      }
    },

    async markAsRead(id: string) {
      const notification = this.notifications.find(n => n.id === id);
      if (notification && notification.read_at === null) {
        const now = new Date().toISOString();
        notification.read_at = now;
        
        try {
          await notificationsApi.markAsRead(id);
        } catch (err) {
          notification.read_at = null;
          console.error('Falha ao marcar notificação como lida:', err);
        }
      }
    },

    startPolling(intervalMs: number = 15000) {
      this.stopPolling();
      this.pollingInterval = window.setInterval(() => {
        this.fetchNotifications(false, 1);
      }, intervalMs);
    },

    stopPolling() {
      if (this.pollingInterval) {
        clearInterval(this.pollingInterval);
        this.pollingInterval = null;
      }
    }
  }
});
