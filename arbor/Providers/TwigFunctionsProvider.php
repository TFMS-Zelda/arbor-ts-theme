<?php

/*
|--------------------------------------------------------------------------
| Arbor Framework — TwigFunctionsProvider
|--------------------------------------------------------------------------
|
| ⚠️  ARCHIVO DEL NÚCLEO — NO MODIFICAR
|
| Registra las funciones esenciales disponibles en todos los templates
| Twig del tema.
|
| Funciones disponibles en Twig:
|
|   {{ vite() }}       Scripts y estilos de Vite (dev/producción)
|   {{ wp_head() }}    Hooks del <head> de WordPress (SEO, scripts, etc.)
|   {{ wp_footer() }}  Hooks del footer de WordPress (scripts, etc.)
|
| Si necesitas registrar tus propias funciones Twig (shortcodes,
| helpers, etc.), hazlo en un provider personalizado:
|
|     → app/Http/Providers/AppServiceProvider.php
|
*/

namespace Arbor\Providers;

use Twig\TwigFunction;
use function add_filter;
use function ob_start;
use function ob_get_clean;
use function wp_head;
use function wp_footer;

class TwigFunctionsProvider
{
    /**
     * Registra las funciones globales en Twig.
     *
     * ⚠️ No modificar este método.
     */
    public function register(): void
    {
        add_filter('timber/twig', function ($twig) {

            /*
            |--------------------------------------------------------------
            | vite() — Assets de Vite
            |--------------------------------------------------------------
            */
            $twig->addFunction(new TwigFunction(
                'vite',
                function (): string {
                    return (new ViteServiceProvider())->resolveAssets();
                },
                ['is_safe' => ['html']]
            ));

            /*
            |--------------------------------------------------------------
            | wp_head() — Hooks del <head> de WordPress
            |--------------------------------------------------------------
            */
            $twig->addFunction(new TwigFunction(
                'wp_head',
                function (): string {
                    ob_start();
                    wp_head();
                    return ob_get_clean();
                },
                ['is_safe' => ['html']]
            ));

            /*
            |--------------------------------------------------------------
            | wp_footer() — Hooks del footer de WordPress
            |--------------------------------------------------------------
            */
            $twig->addFunction(new TwigFunction(
                'wp_footer',
                function (): string {
                    ob_start();
                    wp_footer();
                    return ob_get_clean();
                },
                ['is_safe' => ['html']]
            ));

            return $twig;
        });
    }
}