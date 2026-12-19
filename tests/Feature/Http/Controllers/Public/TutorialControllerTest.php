<?php

namespace Tests\Feature\Http\Controllers\Public;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TutorialControllerTest extends TestCase
{
    public function test_tutorial_index_lists_every_package_with_unique_seo(): void
    {
        $response = $this->get('/tutorials');

        $response->assertOk();
        $response->assertSee('Laravel package tutorials for the foundations I maintain', false);
        $response->assertSee('Laravel Package Tutorials | Libin K K', false);
        $response->assertSee('https://www.libinkk.in/tutorials', false);
        $response->assertSee('Laravel RBAC permission tutorial for roles, tenants, and explained denials', false);
        $response->assertSee('Laravel modular architecture tutorial for modules, CRUD, and safe disable', false);
        $response->assertSee('Laravel API starter tutorial for responses, filters, and request IDs', false);
        $response->assertSee('Laravel authentication package tutorial for session, Sanctum, JWT, and OTP', false);
        $response->assertSee('index, follow', false);
        $response->assertDontSee('<style', false);
        $response->assertDontSee('onclick=', false);
        $response->assertDontSee('—', false);
        $response->assertDontSee('–', false);
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string, 3: string, 4: string, 5: string}>
     */
    public static function publishedTutorials(): array
    {
        return [
            'permission' => ['/permission', 'Laravel RBAC permission', 'Laravel RBAC Permission Tutorial | Libin K K', 'php artisan permission:install --migrate', 'Problems this Laravel RBAC permission package solves', 'A silent false from can()'],
            'modular' => ['/modular', 'Laravel modular architecture', 'Laravel Modular Architecture Guide | Libin K K', 'php artisan modular:install', 'Problems this Laravel modular architecture solves', 'A flat app folder that mixes every feature'],
            'api-starter' => ['/api-starter', 'Laravel API starter', 'Laravel API Starter Tutorial | Libin K K', 'php artisan api-starter:install', 'Problems this Laravel API starter solves', 'Every controller invents its own JSON'],
            'oneauth' => ['/oneauth', 'Laravel authentication package', 'Laravel Authentication Package | Libin K K', 'php artisan oneauth:install --migrate', 'Problems this Laravel authentication package solves', 'Session, Sanctum, JWT, and OTP live in separate packages'],
        ];
    }

    #[DataProvider('publishedTutorials')]
    public function test_published_tutorial_renders_phrase_commands_and_copy_controls(
        string $path,
        string $phrase,
        string $title,
        string $installCommand,
        string $problemsHeading,
        string $problemTitle,
    ): void {
        $response = $this->get($path);

        $response->assertOk();
        $response->assertSee($title, false);
        $response->assertSee($phrase, false);
        $response->assertSee('https://www.libinkk.in'.$path, false);
        $response->assertSee('TechArticle', false);
        $response->assertSee('HowTo', false);
        $response->assertSee('BreadcrumbList', false);
        $response->assertSee('Important features', false);
        $response->assertSee($problemsHeading, false);
        $response->assertSee($problemTitle, false);
        $response->assertSee('id="problems"', false);
        $response->assertSee('Copy the Artisan commands', false);
        $response->assertSee($installCommand, false);
        $response->assertSee('x-data="copySnippet"', false);
        $response->assertSee('x-data="tutorialToc"', false);
        $response->assertSee('data-lenis-prevent-horizontal', false);
        $response->assertDontSee('data-lenis-prevent>', false);
        $response->assertSee('index, follow', false);
        $response->assertDontSee('—', false);
        $response->assertDontSee('–', false);
        $response->assertDontSee('leverage', false);
        $response->assertDontSee('seamless', false);
        $response->assertDontSee('robust', false);
    }

    public function test_unknown_tutorial_slug_is_not_captured_by_the_package_route(): void
    {
        $this->get('/not-a-package')->assertNotFound();
    }

    public function test_home_package_cards_link_to_the_tutorials(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('href="/permission"', false);
        $response->assertSee('href="/modular"', false);
        $response->assertSee('href="/api-starter"', false);
        $response->assertSee('href="/oneauth"', false);
        $response->assertSee('href="/tutorials"', false);
    }
}
