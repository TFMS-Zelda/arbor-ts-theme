<?php

/*
|--------------------------------------------------------------------------
| archive.php — Archivo de Posts
|--------------------------------------------------------------------------
|
| ✅  ESTE ARCHIVO ES TUYO — Modifica libremente
|
*/

use App\Services\PostService;
use Timber\Timber;

$service = new PostService();
$context = Timber::context();
$context['posts'] = $service->getLatest(12);
$context['title'] = get_the_archive_title();

Timber::render('archives/archive.twig', $context);