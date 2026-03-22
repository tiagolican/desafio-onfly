<script setup lang="ts">
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';
import { LogOut, User, Plane } from 'lucide-vue-next';
import NotificationBell from '../components/NotificationBell.vue';

const authStore = useAuthStore();
const router = useRouter();

const handleLogout = () => {
  authStore.logout();
  router.push('/login');
};
</script>

<template>
  <div class="min-h-screen bg-zinc-50">
    <nav class="bg-white border-b border-zinc-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <div class="flex-shrink-0 flex items-center">
              <Plane class="h-8 w-8 text-blue-600" />
              <span class="ml-2 text-xl font-bold text-zinc-900">Viagens Corp</span>
            </div>
            <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
              <router-link
                to="/"
                class="border-blue-500 text-zinc-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                active-class="border-blue-500 text-zinc-900"
                inactive-class="border-transparent text-zinc-500 hover:border-zinc-300 hover:text-zinc-700"
              >
                Dashboard
              </router-link>
              <router-link
                to="/travels/new"
                class="border-transparent text-zinc-500 hover:border-zinc-300 hover:text-zinc-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                active-class="border-blue-500 text-zinc-900"
              >
                Novo Pedido
              </router-link>
            </div>
          </div>
          <div class="hidden sm:ml-6 sm:flex sm:items-center">
            <div class="flex items-center space-x-4">
              <NotificationBell />
              
              <div class="flex items-center text-sm text-zinc-700 border-l border-zinc-200 pl-4 ml-4">
                <User class="h-4 w-4 mr-1" />
                <span>{{ authStore.user?.name || 'Usuário' }}</span>
                <span v-if="authStore.isAdmin" class="ml-2 px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-800 font-medium">Admin</span>
              </div>
              <button
                @click="handleLogout"
                class="p-2 text-zinc-400 hover:text-zinc-500"
                title="Sair"
              >
                <LogOut class="h-5 w-5" />
              </button>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <main class="py-10">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <router-view />
      </div>
    </main>
  </div>
</template>
