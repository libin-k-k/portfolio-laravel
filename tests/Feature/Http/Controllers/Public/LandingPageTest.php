<?php

namespace Tests\Feature\Http\Controllers\Public;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function pages(): array
    {
        return [
            'about' => ['/about', 'About Libin K K, senior Laravel backend engineer', 'About Libin K K | Laravel Backend Engineer'],
            'backend role' => ['/senior-backend-engineer', 'Senior backend engineer for hire', 'Senior Backend Engineer | Libin K K'],
            'full stack role' => ['/senior-full-stack-engineer', 'Senior full stack engineer for Laravel and NestJS products', 'Senior Full Stack Engineer | Libin K K'],
            'laravel' => ['/services/laravel', 'Laravel backend development for SaaS and operations products', 'Laravel Backend Development | Libin K K'],
            'nestjs' => ['/services/nestjs', 'NestJS backend development for APIs and background jobs', 'NestJS Backend Development | Libin K K'],
            'industries' => ['/industries', 'Industry software development for booking, healthcare, marketplaces, and operations', 'Industry Software Development | Libin K K'],
            'travel' => ['/industries/travel-booking', 'Travel booking software for DMC and ticket booking operations', 'Travel Booking Software | Libin K K'],
            'cab booking' => ['/industries/cab-booking', 'Cab booking software development for dispatch, trip status, and mobile apps', 'Cab Booking Software Development | Libin K K'],
            'hospital management' => ['/industries/hospital-management', 'Hospital management software development for clinics, appointments, and staff operations', 'Hospital Management Software Development | Libin K K'],
            'hospital' => ['/industries/hospital-real-estate', 'Hospital and real estate software for staff and client records', 'Hospital and Real Estate Software | Libin K K'],
            'ecommerce' => ['/industries/ecommerce', 'E-commerce and vendor marketplace development', 'E-commerce Marketplace Development | Libin K K'],
            'crm' => ['/industries/crm-erp', 'CRM and ERP development for admin panels and management tools', 'CRM and ERP Development | Libin K K'],
            'saas architecture' => ['/mysql-saas-architecture', 'SaaS multi-tenant backend architecture and MySQL optimization', 'SaaS and Multi-Tenant Architecture | Libin K K'],
            'work' => ['/work', 'Laravel and NestJS case studies from backend work', 'Selected Backend Work | Libin K K'],
            'faq' => ['/faq', 'Frequently asked questions about hiring Libin K K', 'FAQ | Hiring Libin K K for Backend and Freelance Work'],
            'contact' => ['/contact', 'Hire Libin K K for a role or a freelance project', 'Hire Libin K K | Laravel Backend'],
            'services' => ['/services', 'Freelance web and mobile development services', 'Freelance Web and Mobile Development | Libin K K'],
            'full stack' => ['/services/full-stack', 'Full stack web development across the stack your project needs', 'Full Stack Web Development | Libin K K'],
            'flutter' => ['/services/flutter', 'Flutter mobile app development for freelance projects', 'Flutter Mobile App Development | Libin K K'],
            'kanyakumari' => ['/freelance-developer-in-kanyakumari', 'Freelance developer in Kanyakumari, Libin K K', 'Freelance Developer in Kanyakumari | Libin K K'],
            'thiruvananthapuram' => ['/freelance-developer-in-thiruvananthapuram', 'Freelance developer in Thiruvananthapuram, Libin K K', 'Freelance Developer in Thiruvananthapuram | Libin K K'],
            'kochi' => ['/freelance-developer-in-kochi', 'Freelance developer in Kochi, Libin K K', 'Freelance Developer in Kochi | Libin K K'],
        ];
    }

    #[DataProvider('pages')]
    public function test_public_landing_page_has_its_heading_title_and_canonical(string $path, string $heading, string $title): void
    {
        $response = $this->get($path);

        $response->assertOk();
        $response->assertSee($heading, false);
        $response->assertSee('<title>'.$title.'</title>', false);
        $response->assertSee('rel="canonical" href="https://www.libinkk.in'.$path.'"', false);
        $response->assertSee('content="index, follow"', false);
        $response->assertSee('BreadcrumbList', false);
        $response->assertSee('<h1', false);
        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
        $response->assertDontSee('—', false);
        $response->assertDontSee('–', false);
        $response->assertDontSee('<style', false);
        $response->assertDontSee('onclick=', false);
    }

    public function test_about_page_shows_portrait_locations_and_languages(): void
    {
        $response = $this->get('/about');

        $response->assertOk();
        $response->assertSee('/images/about/libin.webp', false);
        $response->assertSee('Libin K K, senior Laravel backend engineer, in a black shirt', false);
        $response->assertSee('Kanyakumari', false);
        $response->assertSee('Thiruvananthapuram', false);
        $response->assertSee('Kochi', false);
        $response->assertSee('Tamil, native', false);
        $response->assertSee('Malayalam, fluent', false);
        $response->assertSee('English, fluent', false);
        $response->assertSee('knowsLanguage', false);
        $response->assertSee('href="/contact"', false);
    }

    public function test_freelance_service_pages_declare_service_areas(): void
    {
        $response = $this->get('/services/laravel');

        $response->assertOk();
        $response->assertSee('"@type":"Service"', false);
        $response->assertSee('Australia', false);
        $response->assertSee('Europe', false);
        $response->assertSee('areaServed', false);
    }

    public function test_work_page_lists_case_studies(): void
    {
        $response = $this->get('/work');

        $response->assertOk();
        $response->assertSee('PayFlow', false);
        $response->assertSee('href="/work/payflow"', false);
        $response->assertSee('TraceSync AI', false);
        $response->assertSee('TalkNest', false);
        $response->assertSee('Financial services management software', false);
        $response->assertSee('Travel operations management software', false);
        $response->assertSee('Architecture', false);
    }

    public function test_sitemap_includes_new_public_pages(): void
    {
        $response = $this->get('/sitemap.xml');

        foreach ([
            '/about',
            '/senior-backend-engineer',
            '/senior-full-stack-engineer',
            '/services',
            '/services/full-stack',
            '/services/flutter',
            '/services/laravel',
            '/services/nestjs',
            '/industries',
            '/industries/travel-booking',
            '/industries/cab-booking',
            '/industries/hospital-management',
            '/industries/hospital-real-estate',
            '/industries/ecommerce',
            '/industries/crm-erp',
            '/mysql-saas-architecture',
            '/work',
            '/work/payflow',
            '/faq',
            '/contact',
            '/freelance-developer-in-kanyakumari',
            '/freelance-developer-in-thiruvananthapuram',
            '/freelance-developer-in-kochi',
        ] as $path) {
            $response->assertSee('https://www.libinkk.in'.$path, false);
        }
    }

    public function test_home_links_to_about_work_and_contact_pages(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('href="/about"', false);
        $response->assertSee('href="/work"', false);
        $response->assertSee('href="/contact"', false);
        $response->assertSee('href="/services/laravel"', false);
        $response->assertSee('href="/industries/travel-booking"', false);
    }

    public function test_unknown_service_and_industry_are_not_found(): void
    {
        $this->get('/services/unknown')->assertNotFound();
        $this->get('/industries/unknown')->assertNotFound();
        $this->get('/freelance-developer-in-unknown')->assertNotFound();
    }

    public function test_location_pages_cover_local_search_topics_and_name_libin(): void
    {
        foreach ([
            '/freelance-developer-in-kanyakumari' => 'Kanyakumari',
            '/freelance-developer-in-thiruvananthapuram' => 'Thiruvananthapuram',
            '/freelance-developer-in-kochi' => 'Kochi',
        ] as $path => $city) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee('Libin K K', false);
            $response->assertSee('freelance agency in '.$city, false);
            $response->assertSee('Laravel developer in '.$city, false);
            $response->assertSee('senior Laravel developers in '.$city, false);
            $response->assertSee('Budget-friendly software development with premium service in '.$city, false);
            $response->assertSee('Benefits of hiring Libin K K in '.$city, false);
            $response->assertSee('Hospital management software', false);
            $response->assertSee('DMC', false);
            $response->assertSee('"areaServed"', false);
            $response->assertSee('href="/contact?intent=freelance"', false);
        }

        $this->get('/about')->assertSee('href="/freelance-developer-in-kanyakumari"', false);
        $this->get('/services')->assertSee('href="/freelance-developer-in-kochi"', false);
    }

    public function test_faq_page_renders_faq_schema(): void
    {
        $response = $this->get('/faq');

        $response->assertOk();
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertSee('"@type":"Question"', false);
        $response->assertSee('"@type":"Answer"', false);
    }
}
