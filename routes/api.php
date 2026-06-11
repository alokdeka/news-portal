<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\TagController;
use App\Http\Controllers\Api\V1\PageController;
use App\Http\Controllers\Api\V1\MenuController;
use App\Http\Controllers\Api\V1\SettingController;
use App\Http\Controllers\Api\V1\AdminController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\NewsletterController;
use App\Http\Controllers\Api\V1\MediaController;
use App\Http\Controllers\Api\V1\AdvertisementController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\VideoController;

Route::prefix('v1')->group(function () {

    // ── AUTH (rate limited) ────────────────────────────────────────
    Route::middleware('rate.limit:10,60')->group(function () {
        Route::post('auth/register',       [AuthController::class, 'register']);
        Route::post('auth/login',          [AuthController::class, 'login']);
        Route::post('auth/forgot-password',[AuthController::class, 'forgotPassword']);
        Route::post('auth/reset-password', [AuthController::class, 'resetPassword']);
    });

    Route::middleware('jwt')->group(function () {
        Route::post('auth/logout',  [AuthController::class, 'logout']);
        Route::post('auth/refresh', [AuthController::class, 'refresh']);
        Route::get('auth/me',       [AuthController::class, 'me']);
        Route::put('auth/profile',  [AuthController::class, 'updateProfile']);
    });

    // ── PUBLIC SETTINGS ────────────────────────────────────────────
    Route::get('settings',     [SettingController::class, 'index']);
    Route::get('settings/{key}', [SettingController::class, 'show']);

    // ── PUBLIC ARTICLES ────────────────────────────────────────────
    Route::get('articles/trending',      [ArticleController::class, 'trending']);
    Route::get('articles/search',        [ArticleController::class, 'search']);
    Route::get('articles/related/{id}',  [ArticleController::class, 'related']);
    Route::get('articles',               [ArticleController::class, 'index']);
    Route::get('articles/{slug}',        [ArticleController::class, 'show']);

    // ── PUBLIC CATEGORIES ──────────────────────────────────────────
    Route::get('categories',         [CategoryController::class, 'index']);
    Route::get('categories/{slug}',  [CategoryController::class, 'show']);

    // ── PUBLIC TAGS ────────────────────────────────────────────────
    Route::get('tags',         [TagController::class, 'index']);
    Route::get('tags/{slug}',  [TagController::class, 'show']);

    // ── PUBLIC PAGES & MENUS ───────────────────────────────────────
    Route::get('pages',             [PageController::class, 'index']);
    Route::get('pages/{slug}',      [PageController::class, 'show']);
    Route::get('menus/{location}',  [MenuController::class, 'show']);

    // ── PUBLIC ADS ────────────────────────────────────────────────
    Route::get('ads', [AdvertisementController::class, 'index']);

    // ── PUBLIC VIDEOS ───────────────────────────────────────────
    Route::get('videos', [VideoController::class, 'index']);

    // ── PUBLIC COMMENTS ────────────────────────────────────────────
    Route::get('articles/{articleId}/comments', [CommentController::class, 'index']);
    Route::post('articles/{articleId}/comments', [CommentController::class, 'store'])
        ->middleware('rate.limit:5,60');

    // ── NEWSLETTER (public subscribe/unsubscribe) ─────────────────
    Route::post('newsletter/subscribe',   [NewsletterController::class, 'subscribe']);
    Route::post('newsletter/unsubscribe', [NewsletterController::class, 'unsubscribe']);

    // ── PUBLIC AUTHOR PROFILE ─────────────────────────────────────
    Route::get('users/{id}', [UserController::class, 'show']);

    // ── PROTECTED ROUTES ──────────────────────────────────────────
    Route::middleware('jwt')->group(function () {

        // Article write operations
        Route::middleware('role:superadmin,editor,author')->group(function () {
            Route::get('admin/articles',   [ArticleController::class, 'adminIndex']);
            Route::patch('admin/articles/bulk-status', [ArticleController::class, 'bulkUpdateStatus']);
            Route::delete('admin/articles/bulk', [ArticleController::class, 'bulkDestroy']);
            Route::post('articles',        [ArticleController::class, 'store']);
            Route::get('articles/{id}/edit',[ArticleController::class, 'edit']);
            Route::put('articles/{id}',    [ArticleController::class, 'update']);
            Route::delete('articles/{id}', [ArticleController::class, 'destroy']);

            // Media library (accessible by all authors)
            Route::get('admin/media',        [MediaController::class, 'index']);
            Route::post('admin/media',       [MediaController::class, 'store']);
            Route::put('admin/media/{id}',   [MediaController::class, 'update']);
            Route::delete('admin/media/{id}',[MediaController::class, 'destroy']);
        });

        // Admin-only routes
        Route::prefix('admin')->middleware('role:superadmin')->group(function () {
            Route::get('dashboard',  [AdminController::class, 'dashboard']);
            Route::get('analytics',  [AdminController::class, 'analytics']);
            Route::get('audit-logs', [AdminController::class, 'auditLogs']);

            // Settings management
            Route::put('settings',   [SettingController::class, 'update']);
            Route::get('menus',      [MenuController::class, 'index']);

            // Category management
            Route::get('categories',         [CategoryController::class, 'adminIndex']);
            Route::post('categories',        [CategoryController::class, 'store']);
            Route::put('categories/{id}',    [CategoryController::class, 'update']);
            Route::delete('categories/{id}', [CategoryController::class, 'destroy']);

            // Tag management
            Route::post('tags',        [TagController::class, 'store']);
            Route::delete('tags/{id}', [TagController::class, 'destroy']);

            // Page management
            Route::post('pages',        [PageController::class, 'store']);
            Route::put('pages/{id}',    [PageController::class, 'update']);
            Route::delete('pages/{id}', [PageController::class, 'destroy']);

            // Menu management
            Route::post('menus',        [MenuController::class, 'store']);
            Route::put('menus/{id}',    [MenuController::class, 'update']);
            Route::delete('menus/{id}', [MenuController::class, 'destroy']);

            // Comment moderation
            Route::get('comments',         [CommentController::class, 'adminIndex']);
            Route::post('comments/{id}/reply', [CommentController::class, 'reply']);
            Route::put('comments/{id}',    [CommentController::class, 'update']);
            Route::delete('comments/{id}', [CommentController::class, 'destroy']);

            // Newsletter admin
            Route::get('newsletter', [NewsletterController::class, 'index']);
            Route::post('newsletter/broadcast', [NewsletterController::class, 'broadcast']);



            // Advertisements
            Route::get('ads',         [AdvertisementController::class, 'adminIndex']);
            Route::post('ads',        [AdvertisementController::class, 'store']);
            Route::put('ads/{id}',    [AdvertisementController::class, 'update']);
            Route::delete('ads/{id}', [AdvertisementController::class, 'destroy']);

            // Videos
            Route::get('videos',              [VideoController::class, 'adminIndex']);
            Route::post('videos',             [VideoController::class, 'store']);
            Route::post('videos/{id}',        [VideoController::class, 'update']); // _method=PUT via FormData
            Route::delete('videos/{id}',      [VideoController::class, 'destroy']);

            // Users
            Route::get('users',          [UserController::class, 'index']);
            Route::post('users',         [UserController::class, 'store']);
            Route::post('users/{id}/force-reset', [UserController::class, 'forceResetPassword']);
            Route::put('users/{id}',     [UserController::class, 'update']);
            Route::delete('users/{id}',  [UserController::class, 'destroy']);

            // Notifications
            Route::get('notifications',             [NotificationController::class, 'index']);
            Route::put('notifications/read-all',    [NotificationController::class, 'markAllAsRead']);
            Route::put('notifications/{id}/read',   [NotificationController::class, 'markAsRead']);
        });
    });
});
