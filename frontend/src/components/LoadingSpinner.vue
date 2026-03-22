<script setup lang="ts">
import { Loader2 } from 'lucide-vue-next';

defineProps<{
  size?: 'sm' | 'md' | 'lg';
  color?: string;
}>();

const sizeClasses = {
  sm: 'h-4 w-4',
  md: 'h-8 w-8',
  lg: 'h-12 w-12',
};
</script>

<template>
  <div class="flex justify-center items-center">
    <Loader2 
      :class="[
        sizeClasses[size || 'md'], 
        color || 'text-blue-600', 
        'animate-spin'
      ]" 
    />
  </div>
</template>
