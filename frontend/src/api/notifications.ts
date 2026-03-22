import api from './axios';
import type { AppNotification } from './types';

export const notificationsApi = {
  async fetchAll(page: number = 1): Promise<{ data: AppNotification[], meta?: any }> {
    const response = await api.get(`/notifications?page=${page}`);
    
    if (response.data && response.data.meta && response.data.data) {
      return {
        data: response.data.data,
        meta: response.data.meta
      };
    }
    
    if (response.data && response.data.current_page) {
       return {
         data: response.data.data,
         meta: {
           current_page: response.data.current_page,
           last_page: response.data.last_page,
           total: response.data.total
         }
       };
    }

    if (Array.isArray(response.data)) {
      return { data: response.data };
    }
    
    if (response.data && Array.isArray(response.data.data)) {
      return { data: response.data.data };
    }
    
    return { data: [] };
  },

  async markAsRead(id: string): Promise<void> {
    await api.post(`/notifications/${id}/read`);
  }
};
