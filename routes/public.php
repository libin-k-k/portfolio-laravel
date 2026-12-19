<?php

use App\Http\Controllers\Public\ArchitectureController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\TutorialController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('public.home');
Route::get('/architecture', [ArchitectureController::class, 'index'])->name('public.architecture.index');
Route::get('/architecture/{slug}', [ArchitectureController::class, 'show'])
    ->where('slug', 'mvc|service-layer|repository-pattern|clean-architecture|hexagonal-architecture|domain-driven-design|modular-monolith|microservices')
    ->name('public.architecture.show');
Route::get('/tutorials', [TutorialController::class, 'index'])->name('public.tutorials.index');
Route::get('/{slug}', [TutorialController::class, 'show'])
    ->where('slug', 'permission|modular|api-starter|oneauth')
    ->name('public.tutorials.show');
Route::get('/blog', [BlogController::class, 'index'])->name('public.blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('public.blog.show');
Route::get('/sitemap.xml', SitemapController::class)->name('public.sitemap');
