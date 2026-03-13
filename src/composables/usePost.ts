import { ref } from 'vue'

export interface Post {
  id: number
  title: string
  excerpt: string
  link: string
  thumbnail: string | null
}

export function usePosts(initialPosts: Post[] = []) {
  const posts = ref<Post[]>(initialPosts)
  return { posts }
}