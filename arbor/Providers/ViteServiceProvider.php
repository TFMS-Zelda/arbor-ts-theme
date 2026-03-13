<?php

/*
|--------------------------------------------------------------------------
| Arbor Framework — ViteServiceProvider
|--------------------------------------------------------------------------
|
| ⚠️  ARCHIVO DEL NÚCLEO — NO MODIFICAR
|
| Gestiona la carga de assets generados por Vite, tanto en modo
| desarrollo (HMR activo) como en producción (manifest.json).
|
| Variables disponibles en Twig:
|
|   {{ vite() }}   Scripts y estilos compilados por Vite
|
| Configuración en wp-config.php:
|
|   define('WP_ENV', 'development');
|   define('VITE_DEV_SERVER', 'http://localhost:5173');
|
*/

namespace Arbor\Providers;

use function add_action;
use function add_filter;
use function current_user_can;
use function defined;
use function file_exists;
use function file_get_contents;
use function get_stylesheet_directory;
use function get_stylesheet_directory_uri;
use function json_decode;

class ViteServiceProvider
{
    /**
     * Entry point de Vite.
     *
     * ⚠️ No modificar este valor a menos que cambies la estructura de src/.
     */
    private const VITE_ENTRY = 'src/main.ts';

    /**
     * Registra los assets de Vite en el contexto Twig.
     *
     * ⚠️ No modificar este método.
     */
    public function register(): void
    {
        $this->registerContext();
        $this->registerDebugInfo();
    }

    /**
     * Inyecta los assets de Vite en el contexto global de Twig.
     *
     * ⚠️ No modificar este método.
     */
    private function registerContext(): void
    {
        add_filter('timber/context', function (array $context): array {
            $context['vite'] = $this->resolveAssets();
            return $context;
        });
    }

    /**
     * Muestra información de debug en el footer para administradores.
     *
     * ⚠️ No modificar este método.
     */
    private function registerDebugInfo(): void
    {
        add_action('wp_footer', function () {
            if (! current_user_can('administrator')) return;

            $env    = defined('WP_ENV') ? WP_ENV : 'undefined';
            $server = defined('VITE_DEV_SERVER') ? VITE_DEV_SERVER : 'undefined';

            echo "\n<!-- [Arbor] WP_ENV: {$env} | VITE_DEV_SERVER: {$server} -->\n";
        });
    }

    /**
     * Resuelve los assets según el entorno actual.
     * Público para que TwigFunctionsProvider pueda usarlo en vite().
     *
     * ⚠️ No modificar este método.
     */
    public function resolveAssets(): string
    {
        return $this->isDev()
            ? $this->devAssets()
            : $this->prodAssets();
    }

    /**
     * Devuelve los scripts de Vite en modo desarrollo (HMR).
     *
     * ⚠️ No modificar este método.
     */
    private function devAssets(): string
    {
        $server = defined('VITE_DEV_SERVER') ? VITE_DEV_SERVER : 'http://localhost:5173';
        $entry  = self::VITE_ENTRY;

        return <<<HTML
        <script type="module" src="{$server}/@vite/client"></script>
        <script type="module" src="{$server}/{$entry}"></script>
        HTML;
    }

    /**
     * Devuelve los assets compilados leyendo el manifest.json de Vite.
     *
     * ⚠️ No modificar este método.
     */
    private function prodAssets(): string
    {
        $manifestPath = get_stylesheet_directory() . '/dist/.vite/manifest.json';

        if (! file_exists($manifestPath)) {
            return '<!-- [Arbor] Vite manifest not found. Run: npm run build -->';
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);

        if (! isset($manifest[self::VITE_ENTRY]['file'])) {
            return '<!-- [Arbor] Entry point not found in Vite manifest -->';
        }

        $base   = get_stylesheet_directory_uri() . '/dist/';
        $output = '';

        foreach ($manifest[self::VITE_ENTRY]['css'] ?? [] as $cssFile) {
            $output .= '<link rel="stylesheet" href="' . $base . $cssFile . '">' . "\n";
        }

        $output .= '<script type="module" src="' . $base . $manifest[self::VITE_ENTRY]['file'] . '"></script>';

        return $output;
    }

    /**
     * Determina si el entorno actual es desarrollo.
     *
     * ⚠️ No modificar este método.
     */
    private function isDev(): bool
    {
        return defined('WP_ENV') && WP_ENV === 'development';
    }
}