<?php

/*
|--------------------------------------------------------------------------
| PostRepository
|--------------------------------------------------------------------------
|
| ✅  ESTE ARCHIVO ES TUYO — Modifica libremente
|
| Los repositories son responsables exclusivamente de obtener datos
| desde WordPress/Timber. No deben contener lógica de negocio.
|
| La lógica de negocio (filtros, transformaciones, reglas) va en
| el Service correspondiente:
|
|     → app/Services/PostService.php
|
*/

namespace App\Repositories;

use Timber\Timber;
use Timber\PostQuery;

class PostRepository
{
    /**
     * Obtiene posts con argumentos personalizados.
     *
     * @param  array $args  Argumentos de WP_Query
     */
    public function getAll(array $args = []): PostQuery
    {
        return Timber::get_posts(array_merge([
            'post_type'      => 'post',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ], $args));
    }

    /**
     * Obtiene el post actual en el loop de WordPress.
     */
    public function getCurrent(): ?\Timber\Post
    {
        return Timber::get_post();
    }
}