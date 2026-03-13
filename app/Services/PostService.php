<?php

/*
|--------------------------------------------------------------------------
| PostService
|--------------------------------------------------------------------------
|
| ✅  ESTE ARCHIVO ES TUYO — Modifica libremente
|
| Los services contienen la lógica de negocio de tu aplicación.
| Se comunican con los Repositories para obtener datos y los
| transforman, filtran o preparan antes de entregarlos al template.
|
| Regla: Un service nunca habla directamente con Timber o WP_Query.
| Para eso existen los Repositories.
|
*/

namespace App\Services;

use App\Repositories\PostRepository;

class PostService
{
    public function __construct(
        private PostRepository $repository = new PostRepository()
    ) {
    }

    /**
     * Obtiene los últimos posts listos para Vue (array serializable).
     *
     * @param  int $limit  Número de posts a obtener
     */
    public function getLatest(int $limit = 10): array
    {
        $posts = $this->repository->getAll([
            'posts_per_page' => $limit,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        $result = [];

        foreach ($posts as $post) {
            $result[] = [
                'id' => (int) $post->ID,
                'title' => (string) $post->post_title,
                'excerpt' => (string) wp_trim_words(strip_tags(strip_shortcodes($post->post_content)), 20),
                'link' => (string) get_permalink($post->ID),
                'thumbnail' => get_the_post_thumbnail_url($post->ID, 'medium') ?: null,
            ];
        }

        return $result;
    }

    /**
     * Obtiene el post actual en el loop de WordPress.
     */
    public function getCurrent(): ?\Timber\Post
    {
        return $this->repository->getCurrent();
    }
}