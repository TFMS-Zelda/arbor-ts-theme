/*
|--------------------------------------------------------------------------
| Arbor Framework — Main Entry Point
|--------------------------------------------------------------------------
|
| Punto de entrada de Vite. Aquí se importan los estilos globales
| y se monta la aplicación Vue.
|
| Estilos: src/styles/
| Vue App: src/App.vue
|
*/

// ----------------------------------------------------------
// Styles — Orden importante, no reordenar
// ----------------------------------------------------------
import './styles/_variables.css'
import './styles/_reset.css'
import './styles/_typography.css'
import './styles/_layout.css'
import './styles/_welcome.css'
import './styles/_single.css'

// ----------------------------------------------------------
// Vue App
// ----------------------------------------------------------
import { createApp }  from 'vue'
import App            from './App.vue'
import { Post } from './composables/usePost'

/*
| Arbor monta Vue únicamente cuando existe un #app en la página.
| Los datos se pasan desde PHP via <script id="arbor-posts">.
| Si no hay datos, Vue monta con un array vacío.
*/
const mountEl  = document.getElementById('app')
const dataEl   = document.getElementById('arbor-posts')

if (mountEl) {
  let initialPosts: Post[] = []

  try {
    initialPosts = JSON.parse(dataEl?.textContent ?? '[]')
  } catch (e) {
    console.warn('[Arbor] No se pudieron parsear los posts:', e)
  }

  createApp(App, { initialPosts }).mount(mountEl)
}