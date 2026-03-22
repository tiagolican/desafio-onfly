import api from './axios';
import type { TravelRequest, PaginatedResponse, TravelRequestFilters, TravelRequestStatus } from './types';

export const travelRequestsApi = {
  async fetchAll(filters: TravelRequestFilters = {}): Promise<PaginatedResponse<TravelRequest>> {
    const response = await api.get('/travel-requests', { params: filters });
    return response.data;
  },

  async fetchOne(id: number): Promise<TravelRequest> {
    const response = await api.get(`/travel-requests/${id}`);
    return response.data.data;
  },

  async create(data: { destination: string; departure_date: string; return_date: string }): Promise<TravelRequest> {
    const response = await api.post('/travel-requests', data);
    return response.data.data;
  },

  async updateStatus(id: number, status: TravelRequestStatus): Promise<TravelRequest> {
    const response = await api.patch(`/travel-requests/${id}/status`, { status });
    return response.data.data;
  }
};
