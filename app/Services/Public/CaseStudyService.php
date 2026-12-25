<?php

namespace App\Services\Public;

use App\Helpers\Public\DateHelper;
use App\Helpers\Public\SeoHelper;
use App\Repositories\Public\CaseStudyRepository;
use App\Repositories\Public\PageRepository;

class CaseStudyService
{
    public function __construct(
        private CaseStudyRepository $caseStudies,
        private PageRepository $pages,
        private SeoHelper $seo,
        private DateHelper $dates,
    ) {}

    /**
     * @return array<string, mixed>|null
     */
    public function show(string $slug): ?array
    {
        $caseStudy = $this->caseStudies->findBySlug($slug);

        if ($caseStudy === null) {
            return null;
        }

        $origin = $this->seo->origin();
        $profile = $this->pages->profile();
        $canonical = $this->seo->canonical($caseStudy['path']);
        $breadcrumbs = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Selected work', 'url' => '/work'],
            ['label' => $caseStudy['name'], 'url' => $caseStudy['path']],
        ];

        return [
            'navigation' => $this->pages->navigation($caseStudy['path']),
            'profile' => $profile,
            'caseStudy' => [
                'slug' => $caseStudy['slug'],
                'path' => $caseStudy['path'],
                'name' => $caseStudy['name'],
                'topic' => $caseStudy['topic'],
                'level' => $caseStudy['level'],
                'heading' => $caseStudy['heading'],
                'excerpt' => $caseStudy['excerpt'],
                'stack' => $caseStudy['stack'],
                'source_url' => $caseStudy['source_url'],
                'primary_phrase' => $caseStudy['primary_phrase'],
                'problem_heading' => $caseStudy['problem_heading'],
                'problem_intro' => $caseStudy['problem_intro'],
                'problems' => $caseStudy['problems'],
                'stack_heading' => $caseStudy['stack_heading'],
                'stack_intro' => $caseStudy['stack_intro'],
                'stack_choices' => $caseStudy['stack_choices'],
                'architecture_heading' => $caseStudy['architecture_heading'],
                'architecture_intro' => $caseStudy['architecture_intro'],
                'architecture_reasons' => $caseStudy['architecture_reasons'],
                'architecture_diagram' => $caseStudy['architecture_diagram'],
                'rejected_heading' => $caseStudy['rejected_heading'],
                'rejected_intro' => $caseStudy['rejected_intro'],
                'rejected' => $caseStudy['rejected'],
                'diagram_heading' => $caseStudy['diagram_heading'],
                'diagram_intro' => $caseStudy['diagram_intro'],
                'service_map' => $caseStudy['service_map'],
                'plan_heading' => $caseStudy['plan_heading'],
                'plan_intro' => $caseStudy['plan_intro'],
                'plan_steps' => $caseStudy['plan_steps'],
                'schema_heading' => $caseStudy['schema_heading'],
                'schema_intro' => $caseStudy['schema_intro'],
                'er_diagram' => $caseStudy['er_diagram'],
                'ledger_heading' => $caseStudy['ledger_heading'],
                'ledger_intro' => $caseStudy['ledger_intro'],
                'ledger_rows' => $caseStudy['ledger_rows'],
                'api_heading' => $caseStudy['api_heading'],
                'api_intro' => $caseStudy['api_intro'],
                'api_samples' => $caseStudy['api_samples'],
                'api_notes' => $caseStudy['api_notes'],
                'cycle_heading' => $caseStudy['cycle_heading'],
                'cycle_intro' => $caseStudy['cycle_intro'],
                'diagram' => $caseStudy['diagram'],
                'failures_heading' => $caseStudy['failures_heading'],
                'failures_intro' => $caseStudy['failures_intro'],
                'failure_flows' => $caseStudy['failure_flows'],
                'security_heading' => $caseStudy['security_heading'],
                'security_intro' => $caseStudy['security_intro'],
                'security_flow' => $caseStudy['security_flow'],
                'security_notes' => $caseStudy['security_notes'],
                'testing_heading' => $caseStudy['testing_heading'],
                'testing_intro' => $caseStudy['testing_intro'],
                'testing_rows' => $caseStudy['testing_rows'],
                'testing_notes' => $caseStudy['testing_notes'],
                'testing_ci_url' => $caseStudy['testing_ci_url'],
                'performance_heading' => $caseStudy['performance_heading'],
                'performance_intro' => $caseStudy['performance_intro'],
                'performance_notes' => $caseStudy['performance_notes'],
                'work_heading' => $caseStudy['work_heading'],
                'work_intro' => $caseStudy['work_intro'],
                'work_blocks' => $caseStudy['work_blocks'],
                'toc' => $caseStudy['toc'],
                'updated_at' => $caseStudy['updated_at'],
                'updated_label' => $this->dates->display($caseStudy['updated_at']),
            ],
            'related' => $caseStudy['related'],
            'breadcrumbs' => $this->breadcrumbs($breadcrumbs),
            'seo' => [
                'title' => $this->seo->trimText($caseStudy['seo_title']),
                'description' => $this->seo->trimText($caseStudy['seo_description']),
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
                            'headline' => $caseStudy['heading'],
                            'description' => $caseStudy['seo_description'],
                            'dateModified' => $caseStudy['updated_at'],
                            'mainEntityOfPage' => $canonical,
                            'url' => $canonical,
                            'image' => (string) config('portfolio.og_image'),
                            'inLanguage' => 'en',
                            'about' => [
                                '@type' => 'SoftwareSourceCode',
                                'name' => $caseStudy['name'],
                                'codeRepository' => $caseStudy['source_url'],
                                'programmingLanguage' => ['PHP', 'Go', 'TypeScript'],
                            ],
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
                            'name' => $caseStudy['plan_heading'],
                            'description' => $caseStudy['plan_intro'],
                            'step' => array_map(
                                fn (array $step, int $index): array => [
                                    '@type' => 'HowToStep',
                                    'position' => $index + 1,
                                    'name' => $step['title'],
                                    'text' => $step['copy'],
                                ],
                                $caseStudy['plan_steps'],
                                array_keys($caseStudy['plan_steps']),
                            ),
                        ],
                        $this->breadcrumbJsonLd($breadcrumbs),
                    ],
                ],
            ],
        ];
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
