<?php

namespace Tests\Feature\Http\Controllers\Public;

use Tests\TestCase;

class SitemapControllerTest extends TestCase
{
    public function test_sitemap_lists_home_blog_tutorials_and_every_published_note(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('https://www.libinkk.in/', false);
        $response->assertSee('https://www.libinkk.in/blog', false);
        $response->assertSee('https://www.libinkk.in/blog/laravel-product-backends', false);
        $response->assertSee('https://www.libinkk.in/blog/nestjs-services-and-jobs', false);
        $response->assertSee('https://www.libinkk.in/blog/payments-and-integrations', false);
        $response->assertSee('https://www.libinkk.in/blog/laravel-architecture-foundations', false);
        $response->assertSee('https://www.libinkk.in/blog/travel-booking-software', false);
        $response->assertSee('https://www.libinkk.in/blog/cab-booking-backend', false);
        $response->assertSee('https://www.libinkk.in/blog/multi-tenant-saas', false);
        $response->assertSee('https://www.libinkk.in/blog/financial-services-software', false);
        $response->assertSee('https://www.libinkk.in/blog/hospital-real-estate-software', false);
        $response->assertSee('https://www.libinkk.in/blog/ecommerce-vendor-marketplace', false);
        $response->assertSee('https://www.libinkk.in/blog/crm-erp-admin-panels', false);
        $response->assertSee('https://www.libinkk.in/tutorials', false);
        $response->assertSee('https://www.libinkk.in/architecture', false);
        $response->assertSee('https://www.libinkk.in/work/payflow', false);
        $response->assertSee('https://www.libinkk.in/architecture/mvc', false);
        $response->assertSee('https://www.libinkk.in/architecture/service-layer', false);
        $response->assertSee('https://www.libinkk.in/architecture/repository-pattern', false);
        $response->assertSee('https://www.libinkk.in/architecture/clean-architecture', false);
        $response->assertSee('https://www.libinkk.in/architecture/hexagonal-architecture', false);
        $response->assertSee('https://www.libinkk.in/architecture/domain-driven-design', false);
        $response->assertSee('https://www.libinkk.in/architecture/modular-monolith', false);
        $response->assertSee('https://www.libinkk.in/architecture/microservices', false);
        $response->assertSee('https://www.libinkk.in/permission', false);
        $response->assertSee('https://www.libinkk.in/modular', false);
        $response->assertSee('https://www.libinkk.in/api-starter', false);
        $response->assertSee('https://www.libinkk.in/oneauth', false);
        $response->assertDontSee('/admin', false);
    }
}
