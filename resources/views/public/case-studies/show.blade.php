@extends('public.layouts.app')

@section('content')
    <x-public::navbar :navigation="$navigation" />

    <main id="main" class="blog-page">
        <div class="section-shell">
            <x-public::breadcrumbs :items="$breadcrumbs" />

            <div class="tutorial-show architecture-show">
                <nav
                    class="tutorial-toc"
                    aria-label="On this page"
                    x-data="tutorialToc"
                    :class="{ 'tutorial-toc-ready': true, 'is-open': open }"
                    @keydown.escape.window="open = false"
                    @click.outside="open = false"
                >
                    <button
                        type="button"
                        class="tutorial-toc-toggle"
                        @click="open = ! open"
                        :aria-expanded="open.toString()"
                        aria-controls="case-study-toc-panel"
                    >
                        <span class="tutorial-toc-toggle-copy">
                            <span class="tutorial-toc-kicker">On this page</span>
                            <span class="tutorial-toc-current" x-text="activeLabel">{{ $caseStudy['toc'][0]['label'] ?? 'Problem' }}</span>
                        </span>
                        <x-public::icon name="chevron-down" class="tutorial-toc-chevron" />
                    </button>

                    <div id="case-study-toc-panel" class="tutorial-toc-panel">
                        <p class="section-eyebrow tutorial-toc-heading">On this page</p>
                        <ol class="tutorial-toc-list">
                            @foreach ($caseStudy['toc'] as $item)
                                <li>
                                    <a
                                        href="#{{ $item['id'] }}"
                                        @click="goToSection"
                                        :class="{ 'is-active': activeId === '{{ $item['id'] }}' }"
                                        :aria-current="activeId === '{{ $item['id'] }}' ? 'location' : null"
                                    >{{ $item['label'] }}</a>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </nav>

                <article class="tutorial-article">
                    <header class="blog-hero" data-animate="fade">
                        <p class="section-eyebrow">{{ $caseStudy['topic'] }} · {{ $caseStudy['level'] }}</p>
                        <h1 class="blog-title">{{ $caseStudy['heading'] }}</h1>
                        <p class="blog-lead">{{ $caseStudy['excerpt'] }}</p>
                        <p class="blog-card-meta">
                            <span>{{ $caseStudy['name'] }}</span>
                            <span aria-hidden="true">·</span>
                            <span>{{ $caseStudy['stack'] }}</span>
                            <span aria-hidden="true">·</span>
                            <time datetime="{{ $caseStudy['updated_at'] ?? '' }}">{{ $caseStudy['updated_label'] }}</time>
                        </p>
                    </header>

                    <section id="problem" class="tutorial-section" aria-labelledby="problem-heading">
                        <h2 id="problem-heading" class="blog-h2">{{ $caseStudy['problem_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['problem_intro'] }}</p>
                        <div class="tutorial-problems" data-animate="stagger">
                            @foreach ($caseStudy['problems'] as $problem)
                                <article class="tutorial-feature" data-animate-item>
                                    <h3 class="tutorial-feature-title">{{ $problem['title'] }}</h3>
                                    <p class="blog-copy">{{ $problem['copy'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <section id="stack" class="tutorial-section" aria-labelledby="stack-heading">
                        <h2 id="stack-heading" class="blog-h2">{{ $caseStudy['stack_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['stack_intro'] }}</p>
                        <div class="tutorial-features" data-animate="stagger">
                            @foreach ($caseStudy['stack_choices'] as $choice)
                                <article class="tutorial-feature" data-animate-item>
                                    <h3 class="tutorial-feature-title">{{ $choice['title'] }}</h3>
                                    <p class="blog-copy">{{ $choice['copy'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <section id="architecture" class="tutorial-section" aria-labelledby="architecture-heading">
                        <h2 id="architecture-heading" class="blog-h2">{{ $caseStudy['architecture_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['architecture_intro'] }}</p>
                        <x-public::zoomable-diagram label="PayFlow system architecture diagram">
                            <x-public::architecture-diagram :diagram="$caseStudy['architecture_diagram']" />
                        </x-public::zoomable-diagram>
                        <div class="tutorial-features" data-animate="stagger">
                            @foreach ($caseStudy['architecture_reasons'] as $reason)
                                <article class="tutorial-feature" data-animate-item>
                                    <h3 class="tutorial-feature-title">{{ $reason['title'] }}</h3>
                                    <p class="blog-copy">{{ $reason['copy'] }}</p>
                                </article>
                            @endforeach
                        </div>
                        <h3 class="blog-h2 architecture-subhead">{{ $caseStudy['rejected_heading'] }}</h3>
                        <p class="blog-copy">{{ $caseStudy['rejected_intro'] }}</p>
                        <ul class="blog-list">
                            @foreach ($caseStudy['rejected'] as $item)
                                <li><strong>{{ $item['title'] }}.</strong> {{ $item['copy'] }}</li>
                            @endforeach
                        </ul>
                    </section>

                    <section id="diagram" class="tutorial-section" aria-labelledby="diagram-heading">
                        <h2 id="diagram-heading" class="blog-h2">{{ $caseStudy['diagram_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['diagram_intro'] }}</p>
                        <x-public::zoomable-diagram label="PayFlow service interaction diagram">
                            <x-public::service-map :diagram="$caseStudy['service_map']" />
                        </x-public::zoomable-diagram>
                    </section>

                    <section id="plan" class="tutorial-section" aria-labelledby="plan-heading">
                        <h2 id="plan-heading" class="blog-h2">{{ $caseStudy['plan_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['plan_intro'] }}</p>
                        <ol class="architecture-plan">
                            @foreach ($caseStudy['plan_steps'] as $step)
                                <li class="architecture-plan-step">
                                    <h3 class="tutorial-feature-title">{{ $step['title'] }}</h3>
                                    <p class="blog-copy">{{ $step['copy'] }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </section>

                    <section id="schema" class="tutorial-section" aria-labelledby="schema-heading">
                        <h2 id="schema-heading" class="blog-h2">{{ $caseStudy['schema_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['schema_intro'] }}</p>
                        <x-public::zoomable-diagram label="PayFlow ER diagram">
                            <x-public::er-diagram :diagram="$caseStudy['er_diagram']" />
                        </x-public::zoomable-diagram>
                        <h3 class="blog-h2 architecture-subhead">{{ $caseStudy['ledger_heading'] }}</h3>
                        <p class="blog-copy">{{ $caseStudy['ledger_intro'] }}</p>
                        <div class="schema-table-wrap">
                            <table class="schema-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Account</th>
                                        <th scope="col">Direction</th>
                                        <th scope="col">Amount (paise)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($caseStudy['ledger_rows'] as $row)
                                        <tr>
                                            <td>{{ $row['account'] }}</td>
                                            <td>{{ $row['direction'] }}</td>
                                            <td>{{ $row['amount'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section id="api" class="tutorial-section" aria-labelledby="api-heading">
                        <h2 id="api-heading" class="blog-h2">{{ $caseStudy['api_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['api_intro'] }}</p>
                        <div class="case-study-stack">
                            @foreach ($caseStudy['api_samples'] as $sample)
                                <x-public::code-block :code="$sample['code']" :label="$sample['label']" :language="$sample['language']" />
                            @endforeach
                        </div>
                        <ul class="blog-list">
                            @foreach ($caseStudy['api_notes'] as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    </section>

                    <section id="cycle" class="tutorial-section" aria-labelledby="cycle-heading">
                        <h2 id="cycle-heading" class="blog-h2">{{ $caseStudy['cycle_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['cycle_intro'] }}</p>
                        <x-public::cycle-diagram :diagram="$caseStudy['diagram']" />
                    </section>

                    <section id="failures" class="tutorial-section" aria-labelledby="failures-heading">
                        <h2 id="failures-heading" class="blog-h2">{{ $caseStudy['failures_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['failures_intro'] }}</p>
                        <div class="case-study-stack">
                            @foreach ($caseStudy['failure_flows'] as $flow)
                                <x-public::sequence-flow :flow="$flow" />
                            @endforeach
                        </div>
                    </section>

                    <section id="security" class="tutorial-section" aria-labelledby="security-heading">
                        <h2 id="security-heading" class="blog-h2">{{ $caseStudy['security_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['security_intro'] }}</p>
                        <x-public::sequence-flow :flow="$caseStudy['security_flow']" />
                        <ul class="blog-list">
                            @foreach ($caseStudy['security_notes'] as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    </section>

                    <section id="testing" class="tutorial-section" aria-labelledby="testing-heading">
                        <h2 id="testing-heading" class="blog-h2">{{ $caseStudy['testing_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['testing_intro'] }}</p>
                        <div class="schema-table-wrap">
                            <table class="schema-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Suite</th>
                                        <th scope="col">Result</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($caseStudy['testing_rows'] as $row)
                                        <tr>
                                            <td>{{ $row['suite'] }}</td>
                                            <td>{{ $row['result'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <ul class="blog-list">
                            @foreach ($caseStudy['testing_notes'] as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                        <p class="tutorial-github">
                            <a href="{{ $caseStudy['testing_ci_url'] }}" rel="noopener noreferrer" target="_blank">Open PayFlow CI run 27 on GitHub</a>
                        </p>
                    </section>

                    <section id="performance" class="tutorial-section" aria-labelledby="performance-heading">
                        <h2 id="performance-heading" class="blog-h2">{{ $caseStudy['performance_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['performance_intro'] }}</p>
                        <ul class="blog-list">
                            @foreach ($caseStudy['performance_notes'] as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    </section>

                    <section id="work" class="tutorial-section" aria-labelledby="work-heading">
                        <h2 id="work-heading" class="blog-h2">{{ $caseStudy['work_heading'] }}</h2>
                        <p class="blog-copy">{{ $caseStudy['work_intro'] }}</p>
                        <div class="blog-body">
                            @foreach ($caseStudy['work_blocks'] as $block)
                                @if ($block['type'] === 'p')
                                    <p class="blog-copy">{{ $block['text'] }}</p>
                                @elseif ($block['type'] === 'ul')
                                    <ul class="blog-list">
                                        @foreach ($block['items'] as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                @elseif ($block['type'] === 'note')
                                    <p class="tutorial-note">{{ $block['text'] }}</p>
                                @endif
                            @endforeach
                        </div>
                    </section>

                    <p class="tutorial-github">
                        <a href="{{ $caseStudy['source_url'] }}" rel="noopener noreferrer" target="_blank">Read the PayFlow source on GitHub</a>
                    </p>
                </article>
            </div>

            @if ($related !== [])
                <section class="blog-related" aria-labelledby="related-case-study">
                    <h2 id="related-case-study" class="section-heading">Related pages</h2>
                    <div class="blog-related-list" data-animate="stagger">
                        @foreach ($related as $item)
                            <article class="blog-card" data-animate-item>
                                <p class="blog-card-topic">{{ $item['topic'] }}</p>
                                <h3 class="blog-card-title">
                                    <a href="{{ $item['path'] }}">{{ $item['heading'] }}</a>
                                </h3>
                                <p class="blog-card-excerpt">{{ $item['excerpt'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>

    <x-public::contact-strip :profile="$profile" />
@endsection
