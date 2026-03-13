<?php

/*
|--------------------------------------------------------------------------
| Arbor Framework — Core Bootstrap
|--------------------------------------------------------------------------
|
| ⚠️  ARCHIVO DEL NÚCLEO — NO MODIFICAR
|
| Para registrar tus propios providers ve a:
|     → app/Http/Providers/AppServiceProvider.php
|
*/

/*
|--------------------------------------------------------------------------
| 1. Autoload — Composer
|--------------------------------------------------------------------------
*/
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    add_action('admin_notices', function () {
        echo '<div class="notice notice-error">
                <p>
                    <strong>Arbor Framework:</strong> Composer dependencies not installed.<br>
                    Run <code>composer install</code> in the theme folder.
                </p>
              </div>';
    });
    return;
}

/*
|--------------------------------------------------------------------------
| 2. Core Providers — ⚠️ No eliminar ni reordenar
|--------------------------------------------------------------------------
*/
use Arbor\Providers\TimberServiceProvider;
use Arbor\Providers\ViteServiceProvider;
use Arbor\Providers\TwigFunctionsProvider;

(new TimberServiceProvider())->register();
(new ViteServiceProvider())->register();
(new TwigFunctionsProvider())->register();

/*
|--------------------------------------------------------------------------
| 3. App Service Provider — Tu punto de entrada
|--------------------------------------------------------------------------
*/
use App\Http\Providers\AppServiceProvider;

(new AppServiceProvider())->register();