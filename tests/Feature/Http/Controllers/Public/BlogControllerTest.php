<?php

namespace Tests\Feature\Http\Controllers\Public;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BlogControllerTest extends TestCase
{
    public function test_blog_index_lists_every_service_note_with_unique_seo(): void
    {
        $response = $this->get('/blog');

        $response->assertOk();
        $response->assertSee('Laravel and NestJS backend notes for the services I take on', false);
        $response->assertSee('Laravel and NestJS Backend Notes | Libin K K', false);
        $response->assertSee('https://www.libinkk.in/blog', false);
        $response->assertSee('Laravel product backends that stay readable after launch', false);
        $response->assertSee('NestJS services and jobs when Laravel should not do everything', false);
        $response->assertSee('Payments and integrations that fail in public unless they are checked', false);
        $response->assertSee('Laravel architecture foundations that new modules can reuse', false);
        $response->assertSee('Travel booking software that keeps operations and reporting in step', false);
        $response->assertSee('A cab booking backend has to keep rider, driver, and dispatch on one status', false);
        $response->assertSee('Multi-tenant SaaS backends that keep organizations apart', false);
        $response->assertSee('Financial services software needs payment state and honest SQL', false);
        $response->assertSee('Hospital and real estate software for staff who live in admin screens', false);
        $response->assertSee('E-commerce and vendor marketplace backends with clear order boundaries', false);
        $response->assertSee('CRM and ERP admin panels that operators can actually run', false);
        $response->assertSee('index, follow', false);
        $response->assertDontSee('<style', false);
        $response->assertDontSee('onclick=', false);
        $response->assertDontSee('—', false);
        $response->assertDontSee('–', false);
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function publishedNotes(): array
    {
        return [
            'laravel' => ['laravel-product-backends', 'Laravel product backends', 'Laravel Product Backend Notes | Libin K K'],
            'nestjs' => ['nestjs-services-and-jobs', 'NestJS services and jobs', 'NestJS Services and Jobs | Libin K K'],
            'payments' => ['payments-and-integrations', 'Payments and integrations', 'Payments and Integrations | Libin K K'],
            'architecture' => ['laravel-architecture-foundations', 'Laravel architecture foundations', 'Laravel Architecture Foundations | Libin K K'],
            'travel' => ['travel-booking-software', 'Travel booking software', 'Travel Booking Software Notes | Libin K K'],
            'cab' => ['cab-booking-backend', 'cab booking backend', 'Cab Booking Backend Notes | Libin K K'],
            'saas' => ['multi-tenant-saas', 'Multi-tenant SaaS', 'Multi-Tenant SaaS Backend Notes | Libin K K'],
            'finance' => ['financial-services-software', 'Financial services software', 'Financial Services Software | Libin K K'],
            'hospital' => ['hospital-real-estate-software', 'Hospital and real estate software', 'Hospital and Real Estate Software | Libin K K'],
            'commerce' => ['ecommerce-vendor-marketplace', 'e-commerce and vendor marketplace', 'E-commerce Vendor Marketplace | Libin K K'],
            'crm' => ['crm-erp-admin-panels', 'CRM and ERP admin panels', 'CRM and ERP Admin Panels | Libin K K'],
        ];
    }

    #[DataProvider('publishedNotes')]
    public function test_published_note_renders_heading_phrase_and_canonical(string $slug, string $phrase, string $title): void
    {
        $response = $this->get('/blog/'.$slug);

        $response->assertOk();
        $response->assertSee($title, false);
        $response->assertSee($phrase, false);
        $response->assertSee('https://www.libinkk.in/blog/'.$slug, false);
        $response->assertSee('BlogPosting', false);
        $response->assertSee('BreadcrumbList', false);
        $response->assertSee('index, follow', false);
        $response->assertDontSee('—', false);
        $response->assertDontSee('–', false);
        $response->assertDontSee('leverage', false);
        $response->assertDontSee('seamless', false);
        $response->assertDontSee('robust', false);
    }

    public function test_unknown_note_returns_404_without_indexing(): void
    {
        $response = $this->get('/blog/not-a-published-note');

        $response->assertNotFound();
        $response->assertSee('This URL is not on the site', false);
        $response->assertSee('noindex, nofollow', false);
    }

    public function test_home_links_to_the_blog_and_service_notes(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('/blog', false);
        $response->assertSee('/blog/laravel-product-backends', false);
        $response->assertSee('/blog/travel-booking-software', false);
        $response->assertSee('/blog/crm-erp-admin-panels', false);
        $response->assertSee('Read all backend notes', false);
    }
}
