<?php

/*
|--------------------------------------------------------------------------
| 404.php — Página no encontrada
|--------------------------------------------------------------------------
|
| ✅  ESTE ARCHIVO ES TUYO — Modifica libremente
|
*/

use Timber\Timber;

$context = Timber::context();
$context['title'] = '404 — Página no encontrada';

Timber::render('404.twig', $context);