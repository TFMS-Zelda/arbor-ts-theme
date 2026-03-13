<template>
  <article class="arbor-card">
    <div class="arbor-card__image" v-if="post.thumbnail">
      <img :src="post.thumbnail" :alt="post.title" />
    </div>
    <div class="arbor-card__body">
      <h2 class="arbor-card__title">{{ post.title }}</h2>
      <p class="arbor-card__excerpt" v-html="post.excerpt"></p>
      <a :href="post.link" class="arbor-card__link">Leer más →</a>
    </div>
  </article>
</template>

<script setup lang="ts">
import { Post } from '@/composables/usePost';


defineProps<{ post: Post }>()
</script>