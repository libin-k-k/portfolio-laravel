<?php

namespace App\Services\Public;

use App\Helpers\Public\DateHelper;
use App\Helpers\Public\SeoHelper;
use App\Repositories\Public\ArchitectureRepository;
use App\Repositories\Public\PageRepository;

class ArchitectureService
{
    public function __construct(
        private ArchitectureRepository $architectures,
        private PageRepository $pages,
        private SeoHelper $seo,
        private DateHelper $dates,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function index(): array
    {
        $origin = $this->seo->origin();
        $profile = $this->pages->profile();
        $items = array_map(fn (array $architecture): array => $this->card($architecture), $this->architectures->all());

        return [
            'navigation' => $this->pages->navigation('/architecture'),
            'profile' => $profile,
            'page' => [
                'eyebrow' => 'Architecture',
                'heading' => 'Laravel backend architecture for products that keep growing',
                'intro' => 'Laravel backend architecture is the map I use before a booking, SaaS, or admin product gets another module. Each page explains the use of that pattern, the projects it fits, how I plan it, and the working cycle a request actually follows.',
            ],
            'architectures' => $items,
            'breadcrumbs' => $this->breadcrumbs([
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Architecture', 'url' => '/architecture'],
            ]),
            'seo' => [
                'title' => $this->seo->trimText('Laravel Backend Architecture | Libin K K'),
                'description' => $this->seo->trimText('Laravel backend architecture from Libin K K: MVC, service layer, repository, clean, hexagonal, DDD, modular monolith, and microservices. See which project fits.'),
                'canonical' => $this->seo->canonical('/architecture'),
                'robots' => 'index, follow',
                'og_type' => 'website',
                'og_image' => (string) config('portfolio.og_image'),
                'locale' => 'en_US',
                'json_ld' => [
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'CollectionPage',
                            'name' => 'Laravel backend architecture',
                            'url' => $this->seo->canonical('/architecture'),
                            'description' => 'Architecture notes from Libin K K on MVC, service layer, repositories, clean architecture, hexagonal adapters, DDD, modular monoliths, and microservices.',
                            'author' => [
                                '@type' => 'Person',
                                'name' => $profile['name'],
                                'url' => $origin,
                            ],
                        ],
                        [
                            '@type' => 'ItemList',
                            'itemListElement' => array_map(
                                fn (array $item, int $index): array => [
                                    '@type' => 'ListItem',
                                    'position' => $index + 1,
                                    'url' => $item['url'],
                                    'name' => $item['heading'],
                                ],
                                $items,
                                array_keys($items),
                            ),
                        ],
                        $this->breadcrumbJsonLd([
                            ['label' => 'Home', 'url' => '/'],
                            ['label' => 'Architecture', 'url' => '/architecture'],
                        ]),
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function show(string $slug): ?array
    {
        $architecture = $this->architectures->findBySlug($slug);

        if ($architecture === null) {
            return null;
        }

        $origin = $this->seo->origin();
        $profile = $this->pages->profile();
        $canonical = $this->seo->canonical($architecture['path']);

        return [
            'navigation' => $this->pages->navigation($architecture['path']),
            'profile' => $profile,
            'architecture' => [
                ...$this->card($architecture),
                'primary_phrase' => $architecture['primary_phrase'],
                'use_heading' => $architecture['use_heading'],
                'use_intro' => $architecture['use_intro'],
                'uses' => $architecture['uses'],
                'fit_heading' => $architecture['fit_heading'],
                'fit_intro' => $architecture['fit_intro'],
                'fits' => $architecture['fits'],
                'unfit_heading' => $architecture['unfit_heading'],
                'unfit_intro' => $architecture['unfit_intro'],
                'unfits' => $architecture['unfits'],
                'plan_heading' => $architecture['plan_heading'],
                'plan_intro' => $architecture['plan_intro'],
                'plan_steps' => $architecture['plan_steps'],
                'cycle_heading' => $architecture['cycle_heading'],
                'cycle_intro' => $architecture['cycle_intro'],
                'diagram' => $architecture['diagram'],
                'work_heading' => $architecture['work_heading'],
                'work_intro' => $architecture['work_intro'],
                'work_blocks' => $architecture['work_blocks'],
                'toc' => $architecture['toc'],
                'updated_label' => $this->dates->display($architecture['updated_at']),
            ],
            'related' => $this->related($architecture),
            'breadcrumbs' => $this->breadcrumbs([
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Architecture', 'url' => '/architecture'],
                ['label' => $architecture['name'], 'url' => $architecture['path']],
            ]),
            'seo' => [
                'title' => $this->seo->trimText($architecture['seo_title']),
                'description' => $this->seo->trimText($architecture['seo_description']),
                'canonical' => $canonical,
                'robots' => 'index, follow',
                'og_type' => 'article',
                'og_image' => (string) config('portfolio.og_image'),
                'locale' => 'en_US',
                'json_ld' => [
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'TechArticle',
                            'headline' => $architecture['heading'],
                            'description' => $architecture['seo_description'],
                            'dateModified' => $architecture['updated_at'],
                            'mainEntityOfPage' => $canonical,
                            'url' => $canonical,
                            'image' => (string) config('portfolio.og_image'),
                            'inLanguage' => 'en',
                            'author' => [
                                '@type' => 'Person',
                                'name' => $profile['name'],
                                'url' => $origin,
                            ],
                            'publisher' => [
                                '@type' => 'Person',
                                'name' => $profile['name'],
                                'url' => $origin,
                            ],
                        ],
                        [
                            '@type' => 'HowTo',
                            'name' => $architecture['plan_heading'],
                            'description' => $architecture['plan_intro'],
                            'step' => array_map(
                                fn (array $step, int $index): array => [
                                    '@type' => 'HowToStep',
                                    'position' => $index + 1,
                                    'name' => $step['title'],
                                    'text' => $step['copy'],
                                ],
                                $architecture['plan_steps'],
                                array_keys($architecture['plan_steps']),
                            ),
                        ],
                        $this->breadcrumbJsonLd([
                            ['label' => 'Home', 'url' => '/'],
                            ['label' => 'Architecture', 'url' => '/architecture'],
                            ['label' => $architecture['name'], 'url' => $architecture['path']],
                        ]),
                    ],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $architecture
     * @return array<string, mixed>
     */
    private function card(array $architecture): array
    {
        return [
            'slug' => $architecture['slug'],
            'path' => $architecture['path'],
            'url' => $this->seo->canonical($architecture['path']),
            'name' => $architecture['name'],
            'topic' => $architecture['topic'],
            'level' => $architecture['level'],
            'heading' => $architecture['heading'],
            'excerpt' => $architecture['excerpt'],
            'use_summary' => $architecture['use_summary'],
            'fit_summary' => $architecture['fit_summary'],
            'updated_at' => $architecture['updated_at'],
        ];
    }

    /**
     * @param  array<string, mixed>  $architecture
     * @return list<array<string, mixed>>
     */
    private function related(array $architecture): array
    {
        $related = [];

        foreach ($architecture['related_slugs'] as $slug) {
            $match = $this->architectures->findBySlug($slug);

            if ($match === null) {
                continue;
            }

            $related[] = $this->card($match);
        }

        return $related;
    }

    /**
     * @param  list<array{label: string, url: string}>  $items
     * @return list<array{label: string, url: string, current: bool}>
     */
    private function breadcrumbs(array $items): array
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
    private function breadcrumbJsonLd(array $items): array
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
