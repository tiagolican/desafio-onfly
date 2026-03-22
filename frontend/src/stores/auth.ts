import { defineStore } from 'pinia';
import api from '../api/axios';
import type { User } from '../api/types';

interface AuthState {
  token: string | null;
  user: User | null;
  loading: boolean;
  error: string | null;
}

export const useAuthStore = defineStore('auth', {
  state: (): AuthState => ({
    token: localStorage.getItem('token'),
    user: null,
    loading: false,
    error: null,
  }),
  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === 'admin',
  },
  actions: {
    async login(email: string, password: string) {
      this.loading = true;
      this.error = null;
      try {
        const response = await api.post('/login', { email, password });
        this.token = response.data.token;
        localStorage.setItem('token', this.token!);
        await this.fetchUser();
      } catch (err: any) {
        this.error = err.response?.data?.message || 'Erro ao realizar login';
        throw err;
      } finally {
        this.loading = false;
      }
    },
    
    async fetchUser() {
      if (!this.token) return;
      try {
        const response = await api.get('/user');
        this.user = response.data;
      } catch (err) {
        console.error('Falha ao buscar dados do usuário', err);
      }
    },
    
    logout() {
      this.token = null;
      this.user = null;
      localStorage.removeItem('token');
    }
  }
});
