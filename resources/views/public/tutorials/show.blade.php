@extends('public.layouts.app')

@section('content')
    <x-public::navbar :navigation="$navigation" />

    <main id="main" class="blog-page">
        <div class="section-shell">
            <x-public::breadcrumbs :items="$breadcrumbs" />

            <div class="tutorial-show">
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
                        aria-controls="tutorial-toc-panel"
                    >
                        <span class="tutorial-toc-toggle-copy">
                            <span class="tutorial-toc-kicker">On this page</span>
                            <span class="tutorial-toc-current" x-text="activeLabel">{{ $tutorial['toc'][0]['label'] ?? 'Problems' }}</span>
                        </span>
                        <x-public::icon name="chevron-down" class="tutorial-toc-chevron" />
                    </button>

                    <div id="tutorial-toc-panel" class="tutorial-toc-panel">
                        <p class="section-eyebrow tutorial-toc-heading">On this page</p>
                        <ol class="tutorial-toc-list">
                            @foreach ($tutorial['toc'] as $item)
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
                        <p class="section-eyebrow">{{ $tutorial['topic'] }}</p>
                        <h1 class="blog-title">{{ $tutorial['heading'] }}</h1>
                        <p class="blog-lead">{{ $tutorial['excerpt'] }}</p>
                        <p class="blog-card-meta">
                            <span>{{ $tutorial['package'] }}</span>
                            <span aria-hidden="true">·</span>
                            <time datetime="{{ $tutorial['updated_at'] }}">{{ $tutorial['updated_label'] }}</time>
                        </p>
                        <p class="tutorial-github">
                            <a href="{{ $tutorial['github'] }}" rel="noopener noreferrer" target="_blank">View {{ $tutorial['package'] }} on GitHub</a>
                        </p>
                    </header>

                    <section id="problems" class="tutorial-section" aria-labelledby="problems-heading">
                        <h2 id="problems-heading" class="blog-h2">{{ $tutorial['problems_heading'] }}</h2>
                        <p class="blog-copy">{{ $tutorial['problems_intro'] }}</p>
                        <div class="tutorial-problems" data-animate="stagger">
                            @foreach ($tutorial['problems'] as $problem)
                                <article class="tutorial-feature" data-animate-item>
                                    <h3 class="tutorial-feature-title">{{ $problem['title'] }}</h3>
                                    <p class="blog-copy">{{ $problem['copy'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <section id="features" class="tutorial-section" aria-labelledby="features-heading">
                        <h2 id="features-heading" class="blog-h2">Important features</h2>
                        <div class="tutorial-features" data-animate="stagger">
                            @foreach ($tutorial['features'] as $feature)
                                <article class="tutorial-feature" data-animate-item>
                                    <h3 class="tutorial-feature-title">{{ $feature['title'] }}</h3>
                                    <p class="blog-copy">{{ $feature['copy'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    @foreach ($tutorial['sections'] as $section)
                        <section id="{{ $section['id'] }}" class="tutorial-section">
                            <h2 class="blog-h2">{{ $section['heading'] }}</h2>
                            <div class="blog-body">
                                @foreach ($section['blocks'] as $block)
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
                                    @elseif (in_array($block['type'], ['command', 'code'], true))
                                        <x-public::code-block
                                            :code="$block['code']"
                                            :label="$block['label']"
                                            :language="$block['language'] ?? 'bash'"
                                        />
                                    @endif
                                @endforeach
                            </div>
                        </section>
                    @endforeach

                    <section id="commands" class="tutorial-section">
                        <h2 class="blog-h2">Copy the Artisan commands</h2>
                        <p class="blog-copy">These are the commands I keep close while installing or checking {{ $tutorial['package'] }}. Copy one, run it in the app root, then read the doctor output before you change product code.</p>
                        <div class="tutorial-commands">
                            @foreach ($tutorial['commands'] as $command)
                                <x-public::code-block
                                    :code="$command['code']"
                                    :label="$command['label']"
                                    language="bash"
                                />
                            @endforeach
                        </div>
                    </section>
                </article>
            </div>

            @if ($related !== [])
                <section class="blog-related" aria-labelledby="related-tutorials">
                    <h2 id="related-tutorials" class="section-heading">Related tutorials</h2>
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
