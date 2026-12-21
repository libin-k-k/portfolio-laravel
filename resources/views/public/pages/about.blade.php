@extends('public.layouts.app')

@section('content')
    <x-public::navbar :navigation="$navigation" />

    <main id="main" class="blog-page landing-page">
        <div class="section-shell">
            <x-public::breadcrumbs :items="$breadcrumbs" />

            <article class="landing-article">
                <header class="about-hero">
                    <div class="about-hero-copy" data-animate="fade">
                        <p class="section-eyebrow">{{ $page['eyebrow'] }}</p>
                        <h1 class="blog-title">{{ $page['heading'] }}</h1>
                        <p class="blog-lead">{{ $page['intro'] }}</p>
                        <div class="landing-actions">
                            <x-public::button href="/contact" variant="accent">Get in touch</x-public::button>
                            <x-public::button href="/work" variant="outline">Review selected work</x-public::button>
                        </div>
                    </div>

                    <figure class="about-portrait">
                        <img
                            src="{{ $page['image']['src'] }}"
                            width="{{ $page['image']['width'] }}"
                            height="{{ $page['image']['height'] }}"
                            alt="{{ $page['image']['alt'] }}"
                            fetchpriority="high"
                        >
                    </figure>
                </header>

                <dl class="about-facts" data-animate="stagger">
                    @foreach ($page['facts'] as $fact)
                        <div class="about-fact" data-animate-item>
                            <dt>{{ $fact['label'] }}</dt>
                            <dd>{{ $fact['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="landing-sections">
                    @foreach ($page['sections'] as $section)
                        <section class="landing-section" data-animate="fade">
                            <h2 class="blog-h2">{{ $section['heading'] }}</h2>
                            @foreach ($section['paragraphs'] as $paragraph)
                                <p class="blog-copy">{{ $paragraph }}</p>
                            @endforeach
                            @if ($section['items'] !== [])
                                <ul class="blog-list">
                                    @foreach ($section['items'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @endif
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
            </article>
        </div>
    </main>

    <x-public::contact-strip :profile="$profile" />
@endsection
