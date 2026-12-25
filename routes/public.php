<?php

use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ArchitectureController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\CaseStudyController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\FaqController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\IndustryController;
use App\Http\Controllers\Public\LocationController;
use App\Http\Controllers\Public\RoleController;
use App\Http\Controllers\Public\SaasArchitectureController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\TutorialController;
use App\Http\Controllers\Public\WorkController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('public.home');
Route::get('/about', AboutController::class)->name('public.about');
Route::get('/senior-backend-engineer', [RoleController::class, 'show'])
    ->defaults('role', 'senior-backend-engineer')
    ->name('public.roles.backend');
Route::get('/senior-full-stack-engineer', [RoleController::class, 'show'])
    ->defaults('role', 'senior-full-stack-engineer')
    ->name('public.roles.fullstack');
Route::get('/services', [ServiceController::class, 'index'])->name('public.services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])
    ->where('slug', 'laravel|nestjs|full-stack|flutter')
    ->name('public.services.show');
Route::get('/industries', [IndustryController::class, 'index'])->name('public.industries.index');
Route::get('/industries/{slug}', [IndustryController::class, 'show'])
    ->where('slug', 'travel-booking|cab-booking|hospital-management|hospital-real-estate|ecommerce|crm-erp')
    ->name('public.industries.show');
Route::get('/mysql-saas-architecture', SaasArchitectureController::class)->name('public.mysql-saas-architecture');
Route::get('/work', WorkController::class)->name('public.work');
Route::get('/work/{slug}', [CaseStudyController::class, 'show'])
    ->where('slug', 'payflow')
    ->name('public.work.show');
Route::get('/faq', FaqController::class)->name('public.faq');
Route::get('/freelance-developer-in-{location}', [LocationController::class, 'show'])
    ->where('location', 'kanyakumari|thiruvananthapuram|kochi')
    ->name('public.locations.show');
Route::get('/contact', [ContactController::class, 'show'])->name('public.contact.show');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('public.contact.store');
Route::get('/architecture', [ArchitectureController::class, 'index'])->name('public.architecture.index');
Route::get('/architecture/{slug}', [ArchitectureController::class, 'show'])
    ->where('slug', 'mvc|service-layer|repository-pattern|clean-architecture|hexagonal-architecture|domain-driven-design|modular-monolith|microservices')
    ->name('public.architecture.show');
Route::get('/tutorials', [TutorialController::class, 'index'])->name('public.tutorials.index');
Route::get('/{slug}', [TutorialController::class, 'show'])
    ->where('slug', 'permission|modular|api-starter|oneauth|razorpay-laravel|twilio-otp-laravel|mysql-query-optimization')
    ->name('public.tutorials.show');
Route::get('/blog', [BlogController::class, 'index'])->name('public.blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('public.blog.show');
Route::get('/sitemap.xml', SitemapController::class)->name('public.sitemap');
