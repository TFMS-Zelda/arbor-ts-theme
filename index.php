<?php

/*
|--------------------------------------------------------------------------
| index.php — Blog / Archivo de Posts
|--------------------------------------------------------------------------
|
| ✅  ESTE ARCHIVO ES TUYO — Modifica libremente
|
*/

use App\Services\PostService;
use Timber\Timber;

$service = new PostService();
$context = Timber::context();
$context['posts'] = $service->getLatest(10);

Timber::render('index.twig', $context);