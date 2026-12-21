<?php

namespace App\Services\Public;

use App\Helpers\Public\SeoHelper;
use App\Repositories\Public\PageRepository;

class PageService
{
    public function __construct(
        private PageRepository $pages,
        private BlogService $blog,
        private SeoHelper $seo,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function home(): array
    {
        $origin = $this->seo->origin();
        $profile = $this->pages->profile();

        return [
            'navigation' => $this->pages->navigation('/'),
            'writing' => [
                'id' => 'writing',
                'eyebrow' => 'Writing',
                'heading' => 'Notes on the services I actually take on',
                'intro' => 'Each service and industry on this site has a longer note. The writing stays close to Laravel, NestJS, MySQL, and the operational systems those stacks usually support.',
                'posts' => $this->blog->teasers(3),
                'more' => ['label' => 'Read all backend notes', 'url' => '/blog'],
            ],
            'banner' => $this->pages->banner(),
            'proof' => $this->pages->proof(),
            'services' => $this->pages->services(),
            'industries' => $this->pages->industries(),
            'approach' => $this->pages->approach(),
            'engagement' => $this->pages->engagement(),
            'experience' => $this->pages->experience(),
            'work' => $this->pages->work(),
            'packages' => $this->pages->packages(),
            'architectures' => $this->pages->architectures(),
            'skills' => $this->pages->skills(),
            'profile' => $profile,
            'seo' => [
                'title' => $this->seo->trimText('Senior Laravel Backend Engineer | Libin K K'),
                'description' => $this->seo->trimText('Libin K K has 4 years of experience with Laravel, PHP, NestJS, React.js, and Vue.js. Freelance work covers web applications and Flutter mobile apps, delivered with a freelance team.'),
                'canonical' => $this->seo->canonical('/'),
                'robots' => 'index, follow',
                'og_type' => 'website',
                'og_image' => (string) config('portfolio.og_image'),
                'locale' => 'en_US',
                'json_ld' => [
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'Person',
                            'name' => $profile['name'],
                            'url' => $origin,
                            'email' => $profile['email'],
                            'telephone' => $profile['phone'],
                            'image' => $origin.'/images/about/libin.webp',
                            'birthPlace' => [
                                '@type' => 'Place',
                                'name' => 'Kanyakumari, Tamil Nadu, India',
                            ],
                            'knowsLanguage' => [
                                ['@type' => 'Language', 'name' => 'Tamil'],
                                ['@type' => 'Language', 'name' => 'Malayalam'],
                                ['@type' => 'Language', 'name' => 'English'],
                            ],
                            'address' => [
                                '@type' => 'PostalAddress',
                                'addressLocality' => 'Kochi',
                                'addressRegion' => 'Kerala',
                                'addressCountry' => 'IN',
                            ],
                            'jobTitle' => [
                                'Senior Backend Engineer',
                                'Senior Software Full Stack Engineer',
                                'Backend Engineer',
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
                                'travel booking software',
                                'cab booking systems',
                                'payment integrations',
                                'Redis',
                                'BullMQ',
                            ],
                        ],
                        [
                            '@type' => 'WebSite',
                            'name' => 'Libin K K',
                            'url' => $origin,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function notFound(): array
    {
        $profile = $this->pages->profile();

        return [
            'navigation' => $this->pages->navigation(''),
            'profile' => $profile,
            'seo' => [
                'title' => $this->seo->trimText('Page not found | Libin K K'),
                'description' => $this->seo->trimText('This URL is not on the Libin K K site. Return home or open the backend notes for Laravel, NestJS, and the industry systems those stacks support.'),
                'canonical' => $this->seo->canonical('/'),
                'robots' => 'noindex, nofollow',
                'og_type' => 'website',
                'og_image' => (string) config('portfolio.og_image'),
                'locale' => 'en_US',
                'json_ld' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebPage',
                    'name' => 'Page not found',
                    'url' => $this->seo->origin(),
                ],
            ],
        ];
    }
}
