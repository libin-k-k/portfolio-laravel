<?php

namespace App\Services\Public;

use App\Helpers\Public\DateHelper;
use App\Helpers\Public\ReadingTimeHelper;
use App\Helpers\Public\SeoHelper;
use App\Repositories\Public\BlogRepository;
use App\Repositories\Public\PageRepository;

class BlogService
{
    public function __construct(
        private BlogRepository $blog,
        private PageRepository $pages,
        private SeoHelper $seo,
        private DateHelper $dates,
        private ReadingTimeHelper $readingTime,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function index(): array
    {
        $origin = $this->seo->origin();
        $profile = $this->pages->profile();
        $posts = array_map(fn (array $post): array => $this->card($post), $this->blog->all());

        return [
            'navigation' => $this->pages->navigation('/blog'),
            'profile' => $profile,
            'page' => [
                'eyebrow' => 'Writing',
                'heading' => 'Laravel and NestJS backend notes for the services I take on',
                'intro' => 'These Laravel and NestJS backend notes cover product work, jobs, payments, architecture, and the industry systems those stacks usually sit inside. Each piece is written for a hiring manager or a client who needs the work explained in plain language.',
            ],
            'posts' => $posts,
            'breadcrumbs' => $this->breadcrumbs([
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Blog', 'url' => '/blog'],
            ]),
            'seo' => [
                'title' => $this->seo->trimText('Laravel and NestJS Backend Notes | Libin K K'),
                'description' => $this->seo->trimText('Read backend notes from Libin K K on Laravel product work, NestJS services, payments, SaaS tenancy, booking systems, and admin tools for employers and freelance clients.'),
                'canonical' => $this->seo->canonical('/blog'),
                'robots' => 'index, follow',
                'og_type' => 'website',
                'og_image' => (string) config('portfolio.og_image'),
                'locale' => 'en_US',
                'json_ld' => [
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'Blog',
                            'name' => 'Libin K K backend notes',
                            'url' => $this->seo->canonical('/blog'),
                            'description' => 'Notes on Laravel, NestJS, and the operational systems those stacks support.',
                            'author' => [
                                '@type' => 'Person',
                                'name' => $profile['name'],
                                'url' => $origin,
                            ],
                        ],
                        [
                            '@type' => 'ItemList',
                            'itemListElement' => array_map(
                                fn (array $post, int $index): array => [
                                    '@type' => 'ListItem',
                                    'position' => $index + 1,
                                    'url' => $post['url'],
                                    'name' => $post['heading'],
                                ],
                                $posts,
                                array_keys($posts),
                            ),
                        ],
                        $this->breadcrumbJsonLd([
                            ['label' => 'Home', 'url' => '/'],
                            ['label' => 'Blog', 'url' => '/blog'],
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
        $post = $this->blog->findBySlug($slug);

        if ($post === null) {
            return null;
        }

        $origin = $this->seo->origin();
        $profile = $this->pages->profile();
        $presented = $this->article($post);
        $canonical = $this->seo->canonical('/blog/'.$post['slug']);

        return [
            'navigation' => $this->pages->navigation('/blog/'.$post['slug']),
            'profile' => $profile,
            'post' => $presented,
            'related' => $this->related($post),
            'breadcrumbs' => $this->breadcrumbs([
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Blog', 'url' => '/blog'],
                ['label' => $post['heading'], 'url' => '/blog/'.$post['slug']],
            ]),
            'seo' => [
                'title' => $this->seo->trimText($post['seo_title']),
                'description' => $this->seo->trimText($post['seo_description']),
                'canonical' => $canonical,
                'robots' => 'index, follow',
                'og_type' => 'article',
                'og_image' => (string) config('portfolio.og_image'),
                'locale' => 'en_US',
                'json_ld' => [
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'BlogPosting',
                            'headline' => $post['heading'],
                            'description' => $post['seo_description'],
                            'datePublished' => $post['published_at'],
                            'dateModified' => $post['updated_at'],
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
                        $this->breadcrumbJsonLd([
                            ['label' => 'Home', 'url' => '/'],
                            ['label' => 'Blog', 'url' => '/blog'],
                            ['label' => $post['heading'], 'url' => '/blog/'.$post['slug']],
                        ]),
                    ],
                ],
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function teasers(int $limit = 3): array
    {
        return array_slice(
            array_map(fn (array $post): array => $this->card($post), $this->blog->all()),
            0,
            $limit,
        );
    }

    /**
     * @param  array<string, mixed>  $post
     * @return array<string, mixed>
     */
    private function card(array $post): array
    {
        return [
            'slug' => $post['slug'],
            'url' => $this->seo->canonical('/blog/'.$post['slug']),
            'path' => '/blog/'.$post['slug'],
            'topic' => $post['topic'],
            'heading' => $post['heading'],
            'excerpt' => $post['excerpt'],
            'published_at' => $post['published_at'],
            'published_label' => $this->dates->display($post['published_at']),
            'reading_minutes' => $this->readingTime->minutes($post['body']),
        ];
    }

    /**
     * @param  array<string, mixed>  $post
     * @return array<string, mixed>
     */
    private function article(array $post): array
    {
        return [
            ...$this->card($post),
            'updated_at' => $post['updated_at'],
            'updated_label' => $this->dates->display($post['updated_at']),
            'primary_phrase' => $post['primary_phrase'],
            'service_label' => $post['service_label'],
            'service_url' => $post['service_url'],
            'body' => $post['body'],
        ];
    }

    /**
     * @param  array<string, mixed>  $post
     * @return list<array<string, mixed>>
     */
    private function related(array $post): array
    {
        $related = [];

        foreach ($post['related_slugs'] as $slug) {
            $match = $this->blog->findBySlug($slug);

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
