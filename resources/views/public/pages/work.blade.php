@extends('public.layouts.app')

@section('content')
    <x-public::navbar :navigation="$navigation" />

    <main id="main" class="blog-page landing-page">
        <div class="section-shell">
            <x-public::breadcrumbs :items="$breadcrumbs" />

            <header class="blog-hero" data-animate="fade">
                <p class="section-eyebrow">{{ $page['eyebrow'] }}</p>
                <h1 class="blog-title">{{ $page['heading'] }}</h1>
                <p class="blog-lead">{{ $page['intro'] }}</p>
            </header>

            @if ($page['projects'] === [])
                <p class="blog-empty">No case studies are published yet.</p>
            @else
                <div class="case-study-list">
                    @foreach ($page['projects'] as $project)
                        <article class="case-study" data-animate="fade">
                            <div class="case-study-head">
                                <p class="project-type">{{ $project['type'] }}</p>
                                @if (! empty($project['case_study_path']))
                                    <h2 class="blog-h2">
                                        <a class="blog-inline-link" href="{{ $project['case_study_path'] }}">{{ $project['name'] }}</a>
                                    </h2>
                                @elseif ($project['url'])
                                    <h2 class="blog-h2">
                                        <a class="blog-inline-link" href="{{ $project['url'] }}" rel="noopener noreferrer" target="_blank">{{ $project['name'] }}</a>
                                    </h2>
                                @else
                                    <h2 class="blog-h2">{{ $project['name'] }}</h2>
                                @endif
                                <p class="project-stack">{{ $project['stack'] }}</p>
                            </div>

                            <dl class="case-study-details">
                                <div>
                                    <dt>Problem</dt>
                                    <dd>{{ $project['problem'] }}</dd>
                                </div>
                                <div>
                                    <dt>Architecture</dt>
                                    <dd>{{ $project['architecture'] }}</dd>
                                </div>
                                <div>
                                    <dt>Outcome</dt>
                                    <dd>{{ $project['outcome'] }}</dd>
                                </div>
                            </dl>

                            <ul class="landing-link-list">
                                @foreach ($project['links'] as $link)
                                    <li>
                                        <a class="blog-card-link" href="{{ $link['url'] }}">
                                            {{ $link['label'] }}
                                            <x-public::icon name="arrow-right" class="icon-inline" />
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="landing-sections">
                @foreach ($page['sections'] as $section)
                    <section class="landing-section">
                        <h2 class="blog-h2">{{ $section['heading'] }}</h2>
                        @foreach ($section['paragraphs'] as $paragraph)
                            <p class="blog-copy">{{ $paragraph }}</p>
                        @endforeach
                    </section>
                @endforeach
            </div>

            <nav class="landing-links" aria-label="Related pages">
                <h2 class="blog-h2">Related pages</h2>
                <ul class="landing-link-list">
                    @foreach ($page['links'] as $link)
                        <li>
                            <a class="blog-card-link" href="{{ $link['url'] }}">
                                {{ $link['label'] }}
                                <x-public::icon name="arrow-right" class="icon-inline" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </main>

    <x-public::contact-strip :profile="$profile" />
@endsection
