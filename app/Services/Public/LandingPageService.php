<?php

namespace App\Services\Public;

use App\Helpers\Public\SeoHelper;
use App\Repositories\Public\CountryRepository;
use App\Repositories\Public\LandingPageRepository;
use App\Repositories\Public\PageRepository;
use Illuminate\Http\Request;

class LandingPageService
{
    public function __construct(
        private LandingPageRepository $landingPages,
        private PageRepository $pages,
        private SeoHelper $seo,
        private CountryRepository $countries,
        private VisitorCountryService $visitorCountry,
        private Request $request,
    ) {}

    /**
     * @return array<string, mixed>|null
     */
    public function page(string $key): ?array
    {
        $page = $this->landingPages->find($key);

        if ($page === null) {
            return null;
        }

        $profile = $this->pages->profile();
        $breadcrumbs = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => $page['breadcrumb'], 'url' => $page['path']],
        ];

        return [
            'navigation' => $this->pages->navigation($page['path']),
            'profile' => $profile,
            'page' => $page,
            'breadcrumbs' => $this->breadcrumbs($breadcrumbs),
            'seo' => [
                'title' => $this->seo->trimText($page['seo_title']),
                'description' => $this->seo->trimText($page['seo_description']),
                'canonical' => $this->seo->canonical($page['path']),
                'robots' => 'index, follow',
                'og_type' => $page['kind'] === 'about' ? 'profile' : 'website',
                'og_image' => $page['kind'] === 'about'
                    ? $this->seo->canonical($page['image']['src'])
                    : (string) config('portfolio.og_image'),
                'locale' => 'en_US',
                'json_ld' => [
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        $this->entityJsonLd($page, $profile),
                        $this->breadcrumbJsonLd($breadcrumbs),
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function contact(mixed $intent, mixed $industry): array
    {
        $profile = $this->pages->profile();
        $selectedIntent = match (true) {
            $intent === 'freelance' => 'freelance',
            default => 'hiring',
        };
        $industries = [
            'travel-booking' => 'DMC, travel, and ticket booking',
            'hospital-real-estate' => 'Hospital and real estate',
            'ecommerce' => 'E-commerce and vendor marketplace',
            'crm-erp' => 'CRM, ERP, and admin panels',
            'saas' => 'SaaS and multi-tenant systems',
            'mobile-app' => 'Flutter mobile app',
            'website' => 'Website or full stack web application',
            'other' => 'Another project',
        ];
        $selectedIndustry = is_string($industry) && array_key_exists($industry, $industries)
            ? $industry
            : '';
        $breadcrumbs = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Contact', 'url' => '/contact'],
        ];
        $description = 'Contact Libin K K about a senior engineering role or a freelance web or mobile project. Freelance work includes full stack web applications and Flutter apps.';

        return [
            'navigation' => $this->pages->navigation('/contact'),
            'profile' => $profile,
            'breadcrumbs' => $this->breadcrumbs($breadcrumbs),
            'form' => [
                'intent' => $selectedIntent,
                'intents' => [
                    'hiring' => 'Hiring',
                    'freelance' => 'Freelance',
                ],
                'countries' => $this->countries->all(),
                'country' => $this->visitorCountry->countryCode($this->request),
                'industry' => $selectedIndustry,
                'industries' => $industries,
                'stacks' => [
                    'laravel' => 'Laravel',
                    'nestjs' => 'NestJS',
                    'both' => 'Laravel and NestJS',
                    'full-stack' => 'Full stack web: React.js, Vue.js, PHP, or JavaScript',
                    'flutter' => 'Flutter mobile app',
                    'other' => 'Another stack',
                ],
                'sent' => (bool) session('contact_sent'),
            ],
            'page' => [
                'eyebrow' => 'Contact',
                'heading' => 'Hire Libin K K for a role or a freelance project',
                'intro' => 'Contact Libin K K about a senior engineering role or a freelance project. Freelance projects can be websites, full stack web applications, backend systems, or Flutter mobile apps, in the technology stack the project needs.',
            ],
            'seo' => [
                'title' => $this->seo->trimText('Hire Libin K K | Laravel Backend'),
                'description' => $this->seo->trimText($description),
                'canonical' => $this->seo->canonical('/contact'),
                'robots' => 'index, follow',
                'og_type' => 'website',
                'og_image' => (string) config('portfolio.og_image'),
                'locale' => 'en_US',
                'json_ld' => [
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'ContactPage',
                            'name' => 'Hire Libin K K for a role or a freelance project',
                            'description' => $description,
                            'url' => $this->seo->canonical('/contact'),
                            'about' => $this->person($profile),
                        ],
                        $this->breadcrumbJsonLd($breadcrumbs),
                    ],
                ],
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public function paths(): array
    {
        return [...$this->landingPages->paths(), '/contact'];
    }

    /**
     * @param  array<string, mixed>  $page
     * @param  array<string, mixed>  $profile
     * @return array<string, mixed>
     */
    private function entityJsonLd(array $page, array $profile): array
    {
        $person = $this->person($profile);
        $url = $this->seo->canonical($page['path']);

        if ($page['kind'] === 'faq') {
            return [
                '@type' => 'FAQPage',
                'name' => $page['heading'],
                'description' => $page['seo_description'],
                'url' => $url,
                'mainEntity' => array_map(
                    fn (array $section): array => [
                        '@type' => 'Question',
                        'name' => $section['heading'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => implode(' ', $section['paragraphs']),
                        ],
                    ],
                    $page['sections'],
                ),
            ];
        }

        if ($page['kind'] === 'location') {
            return [
                '@type' => 'Service',
                'name' => $page['heading'],
                'serviceType' => $page['service_type'],
                'description' => $page['seo_description'],
                'url' => $url,
                'provider' => $person,
                'areaServed' => [
                    '@type' => 'City',
                    'name' => $page['area'],
                ],
            ];
        }

        if (in_array($page['kind'], ['service', 'industry'], true)) {
            return [
                '@type' => 'Service',
                'name' => $page['heading'],
                'serviceType' => $page['service_type'],
                'description' => $page['seo_description'],
                'url' => $url,
                'provider' => $person,
                'areaServed' => [
                    ['@type' => 'Country', 'name' => 'Australia'],
                    ['@type' => 'Place', 'name' => 'Europe'],
                    ['@type' => 'City', 'name' => 'Kanyakumari'],
                    ['@type' => 'City', 'name' => 'Thiruvananthapuram'],
                    ['@type' => 'City', 'name' => 'Kochi'],
                ],
            ];
        }

        if ($page['kind'] === 'about') {
            return [
                ...$person,
                'image' => $this->seo->canonical($page['image']['src']),
                'mainEntityOfPage' => $url,
                'description' => $page['seo_description'],
            ];
        }

        if ($page['kind'] === 'work') {
            return [
                '@type' => 'CollectionPage',
                'name' => $page['heading'],
                'description' => $page['seo_description'],
                'url' => $url,
                'about' => $person,
                'hasPart' => array_map(
                    function (array $project): array {
                        $part = [
                            '@type' => 'CreativeWork',
                            'name' => $project['name'],
                            'description' => $project['problem'],
                        ];

                        $url = $project['case_study_path'] ?? $project['url'] ?? null;

                        if (is_string($url) && $url !== '') {
                            $part['url'] = str_starts_with($url, '/')
                                ? $this->seo->canonical($url)
                                : $url;
                        }

                        return $part;
                    },
                    $page['projects'],
                ),
            ];
        }

        return [
            '@type' => 'WebPage',
            'name' => $page['heading'],
            'description' => $page['seo_description'],
            'url' => $url,
            'about' => $person,
        ];
    }

    /**
     * @param  array<string, mixed>  $profile
     * @return array<string, mixed>
     */
    public function person(array $profile): array
    {
        return [
            '@type' => 'Person',
            'name' => $profile['name'],
            'url' => $this->seo->origin(),
            'email' => $profile['email'],
            'telephone' => $profile['phone'],
            'image' => $this->seo->canonical('/images/about/libin.webp'),
            'jobTitle' => [
                'Senior Backend Engineer',
                'Senior Software Full Stack Engineer',
                'Backend Engineer',
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Kochi',
                'addressRegion' => 'Kerala',
                'addressCountry' => 'IN',
            ],
            'birthPlace' => [
                '@type' => 'Place',
                'name' => 'Kanyakumari, Tamil Nadu, India',
            ],
            'knowsLanguage' => [
                ['@type' => 'Language', 'name' => 'Tamil'],
                ['@type' => 'Language', 'name' => 'Malayalam'],
                ['@type' => 'Language', 'name' => 'English'],
            ],
            'sameAs' => [
                $profile['github'],
                $profile['linkedin'],
            ],
            'knowsAbout' => [
                'Laravel',
                'PHP',
                'NestJS',
                'MySQL optimization',
                'SaaS',
                'multi-tenant architecture',
                'REST APIs',
            ],
        ];
    }

    /**
     * @param  list<array{label: string, url: string}>  $items
     * @return list<array{label: string, url: string, current: bool}>
     */
    public function breadcrumbs(array $items): array
    {
        $last = count($items) - 1;

        return array_map(
            fn (array $item, int $index): array => [
                'label' => $item['label'],
                'url' => $item['url'],
                'current' => $index === $last,
            ],
            $items,
            array_keys($items),
        );
    }

    /**
     * @param  list<array{label: string, url: string}>  $items
     * @return array<string, mixed>
     */
    public function breadcrumbJsonLd(array $items): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(
                fn (array $item, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $item['label'],
                    'item' => $this->seo->canonical($item['url']),
                ],
                $items,
                array_keys($items),
            ),
        ];
    }
}
