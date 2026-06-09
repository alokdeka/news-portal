<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeoController;

Route::get('/', fn() => ['status' => 'ok', 'service' => 'News Portal API']);

// SEO endpoints
Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
Route::get('/rss.xml',     [SeoController::class, 'rss']);
Route::get('/robots.txt',  [SeoController::class, 'robots']);

