<?php

/*
|--------------------------------------------------------------------------
| single.php — Post Individual
|--------------------------------------------------------------------------
|
| ✅  ESTE ARCHIVO ES TUYO — Modifica libremente
|
*/

use App\Services\PostService;
use Timber\Timber;

$service = new PostService();
$context = Timber::context();
$context['post'] = $service->getCurrent();

Timber::render('single.twig', $context);