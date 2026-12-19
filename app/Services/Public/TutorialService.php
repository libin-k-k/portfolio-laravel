<?php

namespace App\Services\Public;

use App\Helpers\Public\DateHelper;
use App\Helpers\Public\SeoHelper;
use App\Repositories\Public\PageRepository;
use App\Repositories\Public\TutorialRepository;

class TutorialService
{
    public function __construct(
        private TutorialRepository $tutorials,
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
        $items = array_map(fn (array $tutorial): array => $this->card($tutorial), $this->tutorials->all());

        return [
            'navigation' => $this->pages->navigation('/tutorials'),
            'profile' => $profile,
            'page' => [
                'eyebrow' => 'Tutorials',
                'heading' => 'Laravel package tutorials for the foundations I maintain',
                'intro' => 'These Laravel package tutorials cover libinkk/permission, libinkk/modular, libinkk/api-starter, and libinkk/oneauth. Each page starts with the problems that package solves, then walks through install commands, the first working feature, and the checks I run before a package goes near production.',
            ],
            'tutorials' => $items,
            'breadcrumbs' => $this->breadcrumbs([
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Tutorials', 'url' => '/tutorials'],
            ]),
            'seo' => [
                'title' => $this->seo->trimText('Laravel Package Tutorials | Libin K K'),
                'description' => $this->seo->trimText('Laravel package tutorials from Libin K K for RBAC permission, modular apps, API responses, and OneAuth. Copy the install commands and ship the first feature.'),
                'canonical' => $this->seo->canonical('/tutorials'),
                'robots' => 'index, follow',
                'og_type' => 'website',
                'og_image' => (string) config('portfolio.og_image'),
                'locale' => 'en_US',
                'json_ld' => [
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'CollectionPage',
                            'name' => 'Laravel package tutorials',
                            'url' => $this->seo->canonical('/tutorials'),
                            'description' => 'Tutorials for the Laravel packages maintained by Libin K K.',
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
                            ['label' => 'Tutorials', 'url' => '/tutorials'],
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
        $tutorial = $this->tutorials->findBySlug($slug);

        if ($tutorial === null) {
            return null;
        }

        $origin = $this->seo->origin();
        $profile = $this->pages->profile();
        $canonical = $this->seo->canonical($tutorial['path']);

        return [
            'navigation' => $this->pages->navigation($tutorial['path']),
            'profile' => $profile,
            'tutorial' => [
                ...$this->card($tutorial),
                'github' => $tutorial['github'],
                'primary_phrase' => $tutorial['primary_phrase'],
                'problems_heading' => $tutorial['problems_heading'],
                'problems_intro' => $tutorial['problems_intro'],
                'problems' => $tutorial['problems'],
                'features' => $tutorial['features'],
                'toc' => $tutorial['toc'],
                'sections' => $tutorial['sections'],
                'commands' => $tutorial['commands'],
                'updated_label' => $this->dates->display($tutorial['updated_at']),
            ],
            'related' => $this->related($tutorial),
            'breadcrumbs' => $this->breadcrumbs([
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Tutorials', 'url' => '/tutorials'],
                ['label' => $tutorial['package'], 'url' => $tutorial['path']],
            ]),
            'seo' => [
                'title' => $this->seo->trimText($tutorial['seo_title']),
                'description' => $this->seo->trimText($tutorial['seo_description']),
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
                            'headline' => $tutorial['heading'],
                            'description' => $tutorial['seo_description'],
                            'dateModified' => $tutorial['updated_at'],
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
                            'name' => $tutorial['heading'],
                            'description' => $tutorial['excerpt'],
                            'step' => array_map(
                                fn (array $step, int $index): array => [
                                    '@type' => 'HowToStep',
                                    'position' => $index + 1,
                                    'name' => $step['name'],
                                    'text' => $step['text'],
                                ],
                                $tutorial['howto_steps'],
                                array_keys($tutorial['howto_steps']),
                            ),
                        ],
                        $this->breadcrumbJsonLd([
                            ['label' => 'Home', 'url' => '/'],
                            ['label' => 'Tutorials', 'url' => '/tutorials'],
                            ['label' => $tutorial['package'], 'url' => $tutorial['path']],
                        ]),
                    ],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $tutorial
     * @return array<string, mixed>
     */
    private function card(array $tutorial): array
    {
        return [
            'slug' => $tutorial['slug'],
            'path' => $tutorial['path'],
            'url' => $this->seo->canonical($tutorial['path']),
            'package' => $tutorial['package'],
            'topic' => $tutorial['topic'],
            'heading' => $tutorial['heading'],
            'excerpt' => $tutorial['excerpt'],
            'updated_at' => $tutorial['updated_at'],
        ];
    }

    /**
     * @param  array<string, mixed>  $tutorial
     * @return list<array<string, mixed>>
     */
    private function related(array $tutorial): array
    {
        $related = [];

        foreach ($tutorial['related_slugs'] as $slug) {
            $match = $this->tutorials->findBySlug($slug);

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
