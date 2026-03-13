<template>
  <div class="arbor-container" style="padding-top: var(--space-7);">
    <div class="arbor-grid">
      <Card v-for="post in initialPosts" :key="post.id" :post="post" />
    </div>
  </div>
</template>

<script setup lang="ts">
import Card from '@/components/Card.vue'
import { Post } from './composables/usePost';

defineProps<{ initialPosts: Post[] }>()
</script>