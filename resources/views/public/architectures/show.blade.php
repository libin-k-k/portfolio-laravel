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
                        aria-controls="architecture-toc-panel"
                    >
                        <span class="tutorial-toc-toggle-copy">
                            <span class="tutorial-toc-kicker">On this page</span>
                            <span class="tutorial-toc-current" x-text="activeLabel">{{ $architecture['toc'][0]['label'] ?? 'Use' }}</span>
                        </span>
                        <x-public::icon name="chevron-down" class="tutorial-toc-chevron" />
                    </button>

                    <div id="architecture-toc-panel" class="tutorial-toc-panel">
                        <p class="section-eyebrow tutorial-toc-heading">On this page</p>
                        <ol class="tutorial-toc-list">
                            @foreach ($architecture['toc'] as $item)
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
                        <p class="section-eyebrow">{{ $architecture['topic'] }} · {{ $architecture['level'] }}</p>
                        <h1 class="blog-title">{{ $architecture['heading'] }}</h1>
                        <p class="blog-lead">{{ $architecture['excerpt'] }}</p>
                        <p class="blog-card-meta">
                            <span>{{ $architecture['name'] }}</span>
                            <span aria-hidden="true">·</span>
                            <time datetime="{{ $architecture['updated_at'] }}">{{ $architecture['updated_label'] }}</time>
                        </p>
                    </header>

                    <section id="use" class="tutorial-section" aria-labelledby="use-heading">
                        <h2 id="use-heading" class="blog-h2">{{ $architecture['use_heading'] }}</h2>
                        <p class="blog-copy">{{ $architecture['use_intro'] }}</p>
                        <div class="tutorial-problems" data-animate="stagger">
                            @foreach ($architecture['uses'] as $use)
                                <article class="tutorial-feature" data-animate-item>
                                    <h3 class="tutorial-feature-title">{{ $use['title'] }}</h3>
                                    <p class="blog-copy">{{ $use['copy'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <section id="fit" class="tutorial-section" aria-labelledby="fit-heading">
                        <h2 id="fit-heading" class="blog-h2">{{ $architecture['fit_heading'] }}</h2>
                        <p class="blog-copy">{{ $architecture['fit_intro'] }}</p>
                        <div class="tutorial-features" data-animate="stagger">
                            @foreach ($architecture['fits'] as $fit)
                                <article class="tutorial-feature" data-animate-item>
                                    <h3 class="tutorial-feature-title">{{ $fit['title'] }}</h3>
                                    <p class="blog-copy">{{ $fit['copy'] }}</p>
                                </article>
                            @endforeach
                        </div>
                        <h3 class="blog-h2 architecture-subhead">{{ $architecture['unfit_heading'] }}</h3>
                        <p class="blog-copy">{{ $architecture['unfit_intro'] }}</p>
                        <ul class="blog-list">
                            @foreach ($architecture['unfits'] as $unfit)
                                <li><strong>{{ $unfit['title'] }}.</strong> {{ $unfit['copy'] }}</li>
                            @endforeach
                        </ul>
                    </section>

                    <section id="plan" class="tutorial-section" aria-labelledby="plan-heading">
                        <h2 id="plan-heading" class="blog-h2">{{ $architecture['plan_heading'] }}</h2>
                        <p class="blog-copy">{{ $architecture['plan_intro'] }}</p>
                        <ol class="architecture-plan">
                            @foreach ($architecture['plan_steps'] as $step)
                                <li class="architecture-plan-step">
                                    <h3 class="tutorial-feature-title">{{ $step['title'] }}</h3>
                                    <p class="blog-copy">{{ $step['copy'] }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </section>

                    <section id="cycle" class="tutorial-section" aria-labelledby="cycle-heading">
                        <h2 id="cycle-heading" class="blog-h2">{{ $architecture['cycle_heading'] }}</h2>
                        <p class="blog-copy">{{ $architecture['cycle_intro'] }}</p>
                        <x-public::cycle-diagram :diagram="$architecture['diagram']" />
                    </section>

                    <section id="work" class="tutorial-section" aria-labelledby="work-heading">
                        <h2 id="work-heading" class="blog-h2">{{ $architecture['work_heading'] }}</h2>
                        <p class="blog-copy">{{ $architecture['work_intro'] }}</p>
                        <div class="blog-body">
                            @foreach ($architecture['work_blocks'] as $block)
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
                                @elseif ($block['type'] === 'code')
                                    <x-public::code-block
                                        :code="$block['code']"
                                        :label="$block['label']"
                                        :language="$block['language'] ?? 'php'"
                                    />
                                @endif
                            @endforeach
                        </div>
                    </section>

                    @if ($architecture['slug'] === 'modular-monolith')
                        <p class="tutorial-github">
                            <a href="/modular">Read the libinkk/modular package tutorial</a>
                        </p>
                    @endif
                </article>
            </div>

            @if ($related !== [])
                <section class="blog-related" aria-labelledby="related-architectures">
                    <h2 id="related-architectures" class="section-heading">Related architecture pages</h2>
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
