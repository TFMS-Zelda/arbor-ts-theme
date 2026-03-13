# Arbor Framework

> El framework WordPress que siempre quisiste pero nunca existió.

Arbor combina la potencia nativa de WordPress con una arquitectura moderna inspirada en Laravel: **Service Providers**, **Repository Pattern**, **Timber 2 + Twig**, **Vue 3 + TypeScript** y **Vite**. Sin romper nada. Sin reinventar la rueda.

---

## Stack

| Capa | Tecnología |
|------|-----------|
| CMS | WordPress |
| Templating | Timber 2 + Twig |
| Frontend | Vue 3 + TypeScript |
| Build tool | Vite 5 |
| PHP deps | Composer (PSR-4) |
| Entornos | `wp-config-local.php` / `wp-config.php` |

---

## Estructura del proyecto

```
ArborTS-theme/
│
├── app/                            ← Tu código (namespace: App\)
│   ├── Http/
│   │   └── Providers/
│   │       └── AppServiceProvider.php
│   ├── Repositories/
│   │   └── PostRepository.php
│   └── Services/
│       └── PostService.php
│
├── arbor/                          ← Core del framework — NO modificar
│   └── Providers/
│       ├── TimberServiceProvider.php
│       ├── TwigFunctionsProvider.php
│       └── ViteServiceProvider.php
│
├── bootstrap/
│   └── app.php                     ← Punto de entrada PHP — NO modificar
│
├── src/                            ← Frontend (Vue 3 + TypeScript)
│   ├── components/
│   │   └── Card.vue
│   ├── composables/
│   │   └── usePosts.ts
│   ├── styles/
│   │   ├── _variables.css
│   │   ├── _reset.css
│   │   ├── _typography.css
│   │   ├── _layout.css
│   │   ├── _welcome.css
│   │   └── _single.css
│   ├── App.vue
│   ├── env.d.ts
│   └── main.ts
│
├── views/                          ← Templates Twig
│   ├── base.twig
│   ├── index.twig
│   ├── page.twig
│   └── single.twig
│
├── functions.php                   ← 1 línea. No tocar.
├── index.php
├── single.php
├── page.php
├── style.css                       ← Solo header del tema
├── composer.json
└── package.json
```

---

## Requisitos

- PHP **8.1+**
- WordPress **6.0+**
- Node.js **18+**
- Composer
- XAMPP / Laragon / Local / cualquier servidor local

---

## Instalación

### 1. Clonar el tema

Coloca la carpeta del tema dentro de `wp-content/themes/`:

```bash
cd wp-content/themes/
git clone https://github.com/tu-usuario/arbor-ts-theme ArborTS-theme
```

### 2. Instalar dependencias PHP

```bash
cd ArborTS-theme
composer install
```

Esto instala **Timber 2** y registra los namespaces `Arbor\` y `App\` via PSR-4.

### 3. Instalar dependencias Node

```bash
npm install
```

### 4. Configurar el entorno

Arbor detecta el entorno mediante la constante `WP_ENV` definida en `wp-config.php`.

#### Entorno local (desarrollo)

Crea el archivo `wp-config-local.php` en la raíz de WordPress (al mismo nivel que `wp-config.php`). **Este archivo NO debe subirse a git.**

```php
<?php
// wp-config-local.php — Desarrollo local

define('WP_HOME',    'http://localhost/arbor-ts-theme');
define('WP_SITEURL', 'http://localhost/arbor-ts-theme');

// Base de datos
define('DB_NAME',     'arbor-ts');      // ← Cambia por tu nombre de BD
define('DB_USER',     'root');           // ← Cambia por tu usuario
define('DB_PASSWORD', '');               // ← Cambia por tu contraseña
define('DB_HOST',     'localhost');
define('DB_CHARSET',  'utf8');
define('DB_COLLATE',  '');

// Claves de seguridad — genera las tuyas en:
// https://api.wordpress.org/secret-key/1.1/salt/
define('AUTH_KEY',         'put your unique phrase here');
define('SECURE_AUTH_KEY',  'put your unique phrase here');
define('LOGGED_IN_KEY',    'put your unique phrase here');
define('NONCE_KEY',        'put your unique phrase here');
define('AUTH_SALT',        'put your unique phrase here');
define('SECURE_AUTH_SALT', 'put your unique phrase here');
define('LOGGED_IN_SALT',   'put your unique phrase here');
define('NONCE_SALT',       'put your unique phrase here');

// Entorno — activa Vite HMR
define('WP_ENV',          'development');
define('VITE_DEV_SERVER', 'http://localhost:5173');

// Debug
define('WP_DEBUG',         true);
define('WP_DEBUG_LOG',     true);
define('WP_DEBUG_DISPLAY', true);
define('SCRIPT_DEBUG',     true);
```

> **¿Por qué `wp-config-local.php`?**
> El `wp-config.php` principal detecta automáticamente si existe este archivo y lo carga. Así cada desarrollador tiene su configuración local sin afectar el repositorio.

#### Lógica de detección de entornos en `wp-config.php`

```
wp-config-local.php existe  →  WP_ENV = 'development'  →  Vite HMR activo
Pantheon live               →  WP_ENV = 'production'   →  Assets compilados
Pantheon staging            →  WP_ENV = 'staging'       →  Assets compilados
Sin ninguno de los anteriores → WP_ENV = 'production'   →  Assets compilados
```

### 5. Activar el tema

Ve a **WordPress Admin → Apariencia → Temas** y activa **ArborTS-theme**.

---

## Desarrollo

### Modo desarrollo (Vite HMR)

Asegúrate de tener `WP_ENV = 'development'` y `VITE_DEV_SERVER = 'http://localhost:5173'` en tu `wp-config-local.php`, luego:

```bash
npm run dev
```

Vite levanta el servidor en `http://localhost:5173` con **Hot Module Replacement** activo. Los cambios en CSS y Vue se reflejan instantáneamente sin recargar la página.

### Build para producción

```bash
npm run build
```

Genera los assets optimizados en `dist/` con tree-shaking, TypeScript compilado y CSS minificado. Vite genera `dist/.vite/manifest.json` que Arbor usa para inyectar los assets correctos en producción.

---

## Cómo funciona

### Flujo de datos

```
WordPress (routing)
    └── index.php / single.php / page.php
            └── PostService::getLatest()
                    └── PostRepository (Timber/WP_Query)
                            └── Timber::render('template.twig', $context)
                                    └── Twig template
                                            └── Vue 3 (interactividad)
```

### El rol de cada capa

**`functions.php`** — Una sola línea. Carga el bootstrap.

**`bootstrap/app.php`** — Registra los providers del core en orden: Timber → Vite → TwigFunctions → AppServiceProvider.

**`arbor/Providers/`** — Core del framework. Nunca se modifica.

**`app/Repositories/`** — Solo hacen queries. Usan Timber o WP_Query. No contienen lógica.

**`app/Services/`** — Toda la lógica de negocio. Transforman, filtran y preparan los datos para los templates.

**`views/*.twig`** — Solo presentación. Reciben el contexto de PHP y renderizan HTML limpio.

**`src/`** — Vue 3 monta en `<div id="app">` cuando existe en la página. Los datos llegan via `<script type="application/json">`.

---

## Variables disponibles en Twig

Estas variables están disponibles en **todos** los templates sin declararlas:

| Variable | Descripción |
|----------|-------------|
| `{{ site.name }}` | Nombre del sitio WordPress |
| `{{ site.link }}` | URL principal del sitio |
| `{{ post.title }}` | Título del post actual |
| `{{ body_class }}` | Clases del `<body>` de WordPress |
| `{{ language_attributes }}` | Atributos `lang` del `<html>` |
| `{{ wp_head() }}` | Hooks del `<head>` (SEO, scripts) |
| `{{ wp_footer() }}` | Hooks del footer (scripts) |
| `{{ vite() }}` | Assets de Vite (auto dev/prod) |

---

## Agregar un Custom Post Type

### 1. Repository

```php
// app/Repositories/ProyectoRepository.php
namespace App\Repositories;

use Timber\Timber;

class ProyectoRepository
{
    public function getAll(array $args = []): array
    {
        return Timber::get_posts(array_merge([
            'post_type'      => 'proyecto',
            'posts_per_page' => 10,
            'post_status'    => 'publish',
        ], $args)) ?: [];
    }
}
```

### 2. Service

```php
// app/Services/ProyectoService.php
namespace App\Services;

use App\Repositories\ProyectoRepository;

class ProyectoService
{
    public function __construct(
        private ProyectoRepository $repository = new ProyectoRepository()
    ) {}

    public function getLatest(int $limit = 6): array
    {
        return $this->repository->getAll(['posts_per_page' => $limit]);
    }
}
```

### 3. Template PHP

```php
// archive-proyecto.php
use App\Services\ProyectoService;
use Timber\Timber;

$service  = new ProyectoService();
$context  = Timber::context();
$context['proyectos'] = $service->getLatest(6);

Timber::render('archives/archive-proyecto.twig', $context);
```

### 4. Vista Twig

```twig
{# views/archives/archive-proyecto.twig #}
{% extends 'base.twig' %}

{% block content %}
    {% for proyecto in proyectos %}
        <h2>{{ proyecto.title }}</h2>
    {% endfor %}
{% endblock %}
```

---

## Agregar variables globales al contexto Twig

Si necesitas variables disponibles en **todos** los templates, agrégalas en `AppServiceProvider`:

```php
// app/Http/Providers/AppServiceProvider.php
namespace App\Http\Providers;

use function add_filter;
use function admin_url;

class AppServiceProvider
{
    public function register(): void
    {
        add_filter('timber/context', function (array $context): array {
            $context['admin_url'] = admin_url();
            // $context['mi_variable'] = 'valor';
            return $context;
        });
    }
}
```

---

## .gitignore recomendado

```gitignore
# WordPress
wp-config-local.php
wp-config-pantheon.php

# Node
node_modules/
dist/

# PHP
vendor/
composer.lock  # opcional, algunos prefieren incluirlo

# OS
.DS_Store
Thumbs.db

# IDE
.vscode/
.idea/
```

---

## Solución de problemas

**`composer install` falla** — Verifica que tienes PHP 8.1+ con `php -v`.

**Timber no encontrado** — Ejecuta `composer dump-autoload` después de `composer install`.

**Vite no conecta** — Verifica que `VITE_DEV_SERVER` en `wp-config-local.php` coincide con el puerto donde corre `npm run dev` (por defecto `5173`).

**Assets no cargan en producción** — Ejecuta `npm run build` y verifica que existe `dist/.vite/manifest.json`.

**FOUC (flash de contenido sin estilos)** — Está resuelto en `base.twig` con CSS crítico inline y `visibility: hidden` hasta que el DOM está listo.

---

## Licencia

MIT