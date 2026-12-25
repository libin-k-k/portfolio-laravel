<?php

namespace App\Services\Public;

use App\Helpers\Public\SeoHelper;
use App\Repositories\Public\ArchitectureRepository;
use App\Repositories\Public\BlogRepository;
use App\Repositories\Public\CaseStudyRepository;
use App\Repositories\Public\LandingPageRepository;
use App\Repositories\Public\TutorialRepository;

class SitemapService
{
    public function __construct(
        private SeoHelper $seo,
        private BlogRepository $blog,
        private TutorialRepository $tutorials,
        private ArchitectureRepository $architectures,
        private LandingPageRepository $landingPages,
        private CaseStudyRepository $caseStudies,
    ) {}

    public function xml(): string
    {
        $urls = [
            ['loc' => $this->seo->canonical('/'), 'lastmod' => null],
            ['loc' => $this->seo->canonical('/blog'), 'lastmod' => $this->latestPostDate()],
            ['loc' => $this->seo->canonical('/tutorials'), 'lastmod' => $this->latestTutorialDate()],
            ['loc' => $this->seo->canonical('/architecture'), 'lastmod' => $this->latestArchitectureDate()],
        ];

        foreach ([...$this->landingPages->paths(), '/contact'] as $path) {
            $urls[] = [
                'loc' => $this->seo->canonical($path),
                'lastmod' => null,
            ];
        }

        foreach ($this->architectures->all() as $architecture) {
            $urls[] = [
                'loc' => $this->seo->canonical($architecture['path']),
                'lastmod' => $architecture['updated_at'],
            ];
        }

        foreach ($this->caseStudies->all() as $caseStudy) {
            $urls[] = [
                'loc' => $this->seo->canonical($caseStudy['path']),
                'lastmod' => $caseStudy['updated_at'],
            ];
        }

        foreach ($this->tutorials->all() as $tutorial) {
            $urls[] = [
                'loc' => $this->seo->canonical($tutorial['path']),
                'lastmod' => $tutorial['updated_at'],
            ];
        }

        foreach ($this->blog->all() as $post) {
            $urls[] = [
                'loc' => $this->seo->canonical('/blog/'.$post['slug']),
                'lastmod' => $post['updated_at'],
            ];
        }

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $url) {
            $lines[] = '    <url>';
            $lines[] = '        <loc>'.htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>';

            if (is_string($url['lastmod']) && $url['lastmod'] !== '') {
                $lines[] = '        <lastmod>'.htmlspecialchars($url['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</lastmod>';
            }

            $lines[] = '    </url>';
        }

        $lines[] = '</urlset>';
        $lines[] = '';

        return implode("\n", $lines);
    }

    private function latestPostDate(): ?string
    {
        $dates = array_map(
            fn (array $post): string => $post['updated_at'],
            $this->blog->all(),
        );

        if ($dates === []) {
            return null;
        }

        rsort($dates);

        return $dates[0];
    }

    private function latestTutorialDate(): ?string
    {
        $dates = array_map(
            fn (array $tutorial): string => $tutorial['updated_at'],
            $this->tutorials->all(),
        );

        if ($dates === []) {
            return null;
        }

        rsort($dates);

        return $dates[0];
    }

    private function latestArchitectureDate(): ?string
    {
        $dates = array_map(
            fn (array $architecture): string => $architecture['updated_at'],
            $this->architectures->all(),
        );

        if ($dates === []) {
            return null;
        }

        rsort($dates);

        return $dates[0];
    }
}
