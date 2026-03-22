import { defineStore } from 'pinia';
import { travelRequestsApi } from '../api/travelRequests';
import { useNotificationStore } from './notification';
import type { TravelRequest, PaginatedResponse, TravelRequestFilters, TravelRequestStatus } from '../api/types';

interface TravelState {
  requests: PaginatedResponse<TravelRequest> | null;
  currentRequest: TravelRequest | null;
  loading: boolean;
  error: string | null;
  currentPage: number;
  lastPage: number;
}

export const useTravelStore = defineStore('travel', {
  state: (): TravelState => ({
    requests: null,
    currentRequest: null,
    loading: false,
    error: null,
    currentPage: 1,
    lastPage: 1,
  }),
  actions: {
      async fetchRequests(page: number = 1, filters: TravelRequestFilters = {}) {
          this.loading = true;
          this.error = null;

          try {
              const response = await travelRequestsApi.fetchAll({
                  page,
                  ...filters
              });

              if (page === 1 || !this.requests) {
                  this.requests = response;
              } else {
                  // Prevenir duplicação usando Set para mapear IDs existentes
                  const existingIds = new Set(this.requests.data.map(r => r.id));
                  const newData = response.data.filter((r: TravelRequest) => !existingIds.has(r.id));
                  
                  this.requests.data = [
                      ...this.requests.data,
                      ...newData
                  ];
              }
              
              if (response.meta) {
                  this.currentPage = response.meta.current_page || 1;
                  this.lastPage = response.meta.last_page || 1;
              }

          } catch (err: any) {
              this.error = err.response?.data?.message || 'Erro ao buscar pedidos de viagem';
              throw err;
          } finally {
              this.loading = false;
          }
      },
    
    async fetchRequest(id: number) {
      this.loading = true;
      this.error = null;
      try {
        this.currentRequest = await travelRequestsApi.fetchOne(id);
      } catch (err: any) {
        this.error = err.response?.data?.message || 'Erro ao buscar pedido de viagem';
        throw err;
      } finally {
        this.loading = false;
      }
    },
    
    async createRequest(data: { destination: string; departure_date: string; return_date: string }) {
      this.loading = true;
      this.error = null;
      try {
        return await travelRequestsApi.create(data);
      } catch (err: any) {
        this.error = err.response?.data?.message || 'Erro ao criar pedido de viagem';
        throw err;
      } finally {
        this.loading = false;
      }
    },
    
    async updateStatus(id: number, status: TravelRequestStatus) {
      this.loading = true;
      this.error = null;
      try {
        const updatedRequest = await travelRequestsApi.updateStatus(id, status);
        
        // Update local state if the list exists
        if (this.requests) {
          const index = this.requests.data.findIndex(req => req.id === id);
          if (index !== -1) {
            this.requests.data[index] = updatedRequest;
          }
        }
        
        if (this.currentRequest && this.currentRequest.id === id) {
          this.currentRequest = updatedRequest;
        }

        // 🔄 Atualizar notificações após mudança de status
        const notificationStore = useNotificationStore();
        await notificationStore.fetchNotifications(false);
        
        return updatedRequest;
      } catch (err: any) {
        this.error = err.response?.data?.message || 'Erro ao atualizar status';
        throw err;
      } finally {
        this.loading = false;
      }
    },

      async loadMore(filters: TravelRequestFilters = {}) {
          if (this.currentPage < this.lastPage && !this.loading) {
              await this.fetchRequests(this.currentPage + 1, filters);
          }
      }

  }
});
