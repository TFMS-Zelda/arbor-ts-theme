<?php

/*
|--------------------------------------------------------------------------
| Arbor Framework — TimberServiceProvider
|--------------------------------------------------------------------------
|
| ⚠️  ARCHIVO DEL NÚCLEO — NO MODIFICAR
|
| Inicializa Timber y define el contexto global disponible en todos
| los templates Twig del tema. Las variables registradas aquí estarán
| disponibles en cada vista sin necesidad de declararlas manualmente.
|
| Variables globales disponibles en Twig:
|
|   {{ body_class }}          Clases del body de WordPress
|   {{ language_attributes }} Atributos lang del documento HTML
|
| Si necesitas agregar variables globales propias al contexto Twig,
| hazlo en tu AppServiceProvider o en un provider personalizado:
|
|     → app/Http/Providers/AppServiceProvider.php
|
*/

namespace Arbor\Providers;

use Timber\Timber;
use function add_action;
use function add_filter;
use function class_exists;
use function implode;
use function get_body_class;
use function get_language_attributes;

class TimberServiceProvider
{
    /**
     * Registra Timber y el contexto global de Twig.
     *
     * ⚠️ No modificar este método.
     */
    public function register(): void
    {
        $this->bootTimber();
        $this->registerContext();
    }

    /**
     * Inicializa Timber y define los directorios de vistas.
     *
     * ⚠️ No modificar este método.
     */
    private function bootTimber(): void
    {
        add_action('after_setup_theme', function () {
            if (! class_exists('\Timber\Timber')) {
                add_action('admin_notices', function () {
                    echo '<div class="notice notice-error">
                            <p>
                                <strong>Arbor Framework:</strong> Timber no está instalado.<br>
                                Ejecuta <code>composer install</code> en la carpeta del tema.
                            </p>
                          </div>';
                });
                return;
            }

            Timber::init();

            /*
            |------------------------------------------------------------------
            | Directorios de vistas Twig
            |------------------------------------------------------------------
            |
            | Arbor busca los templates en estos directorios en orden.
            | Puedes añadir subdirectorios pero no elimines los existentes.
            |
            */
            Timber::$dirname = [
                'views',
                'views/singles',
                'views/archives',
            ];
        });
    }

    /**
     * Registra las variables globales del contexto Twig.
     *
     * ⚠️ No modificar este método.
     */
    private function registerContext(): void
    {
        add_filter('timber/context', function (array $context): array {
            $context['body_class']          = implode(' ', get_body_class());
            $context['language_attributes'] = get_language_attributes();

            return $context;
        });
    }
}