<?php

namespace Tests\Feature\Http\Controllers\Public;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ArchitectureControllerTest extends TestCase
{
    public function test_architecture_index_lists_every_pattern_with_unique_seo(): void
    {
        $response = $this->get('/architecture');

        $response->assertOk();
        $response->assertSee('Laravel backend architecture for products that keep growing', false);
        $response->assertSee('Laravel Backend Architecture | Libin K K', false);
        $response->assertSee('https://www.libinkk.in/architecture', false);
        $response->assertSee('MVC architecture in Laravel for Model, View, and Controller', false);
        $response->assertSee('Laravel service layer architecture for booking and payment rules', false);
        $response->assertSee('Laravel repository pattern for User, Booking, and Hotel queries', false);
        $response->assertSee('Laravel clean architecture that keeps use cases off the framework', false);
        $response->assertSee('Hexagonal architecture with ports and adapters for MySQL and Razorpay', false);
        $response->assertSee('Domain-driven design for Booking, Inventory, Payment, and Customer', false);
        $response->assertSee('Modular monolith architecture in one Laravel app with clear modules', false);
        $response->assertSee('Microservices architecture for booking, payment, notification, and analytics', false);
        $response->assertSee('index, follow', false);
        $response->assertDontSee('<style', false);
        $response->assertDontSee('onclick=', false);
        $response->assertDontSee('—', false);
        $response->assertDontSee('–', false);
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string, 3: string, 4: string}>
     */
    public static function publishedArchitectures(): array
    {
        return [
            'mvc' => ['/architecture/mvc', 'MVC architecture in Laravel', 'MVC Architecture in Laravel | Libin K K', 'MVC working cycle', 'cycle-diagram'],
            'service-layer' => ['/architecture/service-layer', 'Laravel service layer architecture', 'Laravel Service Layer Architecture | Libin K K', 'Service layer working cycle', 'BookingService'],
            'repository-pattern' => ['/architecture/repository-pattern', 'Laravel repository pattern', 'Laravel Repository Pattern | Libin K K', 'Repository working cycle', 'BookingRepository'],
            'clean-architecture' => ['/architecture/clean-architecture', 'Laravel clean architecture', 'Laravel Clean Architecture | Libin K K', 'Clean architecture working cycle', 'cycle-diagram-layers'],
            'hexagonal-architecture' => ['/architecture/hexagonal-architecture', 'Hexagonal architecture', 'Hexagonal Architecture Guide | Libin K K', 'Hexagonal working cycle', 'cycle-diagram-hex'],
            'domain-driven-design' => ['/architecture/domain-driven-design', 'Domain-driven design', 'Domain-Driven Design in Laravel | Libin K K', 'Domain-driven design working cycle', 'Inventory domain'],
            'modular-monolith' => ['/architecture/modular-monolith', 'Modular monolith architecture', 'Modular Monolith Architecture | Libin K K', 'Modular monolith working cycle', 'Booking module'],
            'microservices' => ['/architecture/microservices', 'Microservices architecture', 'Microservices Architecture | Libin K K', 'Microservices working cycle', 'Python analytics'],
        ];
    }

    #[DataProvider('publishedArchitectures')]
    public function test_published_architecture_renders_use_fit_plan_and_cycle(
        string $path,
        string $phrase,
        string $title,
        string $cycleHeading,
        string $marker,
    ): void {
        $response = $this->get($path);

        $response->assertOk();
        $response->assertSee($title, false);
        $response->assertSee($phrase, false);
        $response->assertSee('https://www.libinkk.in'.$path, false);
        $response->assertSee('TechArticle', false);
        $response->assertSee('HowTo', false);
        $response->assertSee('BreadcrumbList', false);
        $response->assertSee('id="use"', false);
        $response->assertSee('id="fit"', false);
        $response->assertSee('id="plan"', false);
        $response->assertSee('id="cycle"', false);
        $response->assertSee('id="work"', false);
        $response->assertSee($cycleHeading, false);
        $response->assertSee($marker, false);
        $response->assertSee('x-data="tutorialToc"', false);
        $response->assertSee('index, follow', false);
        $response->assertDontSee('—', false);
        $response->assertDontSee('–', false);
        $response->assertDontSee('leverage', false);
        $response->assertDontSee('seamless', false);
        $response->assertDontSee('robust', false);
    }

    public function test_unknown_architecture_slug_is_not_found(): void
    {
        $this->get('/architecture/not-a-pattern')->assertNotFound();
    }

    public function test_home_architecture_cards_link_to_the_detail_pages(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('href="/architecture"', false);
        $response->assertSee('href="/architecture/mvc"', false);
        $response->assertSee('href="/architecture/service-layer"', false);
        $response->assertSee('href="/architecture/repository-pattern"', false);
        $response->assertSee('href="/architecture/clean-architecture"', false);
        $response->assertSee('href="/architecture/hexagonal-architecture"', false);
        $response->assertSee('href="/architecture/domain-driven-design"', false);
        $response->assertSee('href="/architecture/modular-monolith"', false);
        $response->assertSee('href="/architecture/microservices"', false);
    }
}
