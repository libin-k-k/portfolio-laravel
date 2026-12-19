@extends('public.layouts.app')

@section('content')
    <x-public::navbar :navigation="$navigation" />

    <main id="main" class="blog-page">
        <div class="section-shell">
            <x-public::breadcrumbs :items="$breadcrumbs" />

            <header class="blog-hero" data-animate="fade">
                <p class="section-eyebrow">{{ $page['eyebrow'] }}</p>
                <h1 class="blog-title">{{ $page['heading'] }}</h1>
                <p class="blog-lead">{{ $page['intro'] }}</p>
            </header>

            @if ($architectures === [])
                <p class="blog-empty">No architecture pages are published yet.</p>
            @else
                <div class="architecture-index" data-animate="stagger">
                    @foreach ($architectures as $item)
                        <article class="blog-card architecture-card" data-animate-item>
                            <p class="blog-card-topic">{{ $item['topic'] }} · {{ $item['level'] }}</p>
                            <h2 class="blog-card-title">
                                <a href="{{ $item['path'] }}">{{ $item['heading'] }}</a>
                            </h2>
                            <p class="blog-card-excerpt">{{ $item['excerpt'] }}</p>
                            <p class="architecture-card-meta"><span>Use</span> {{ $item['use_summary'] }}</p>
                            <p class="architecture-card-meta"><span>Fits</span> {{ $item['fit_summary'] }}</p>
                            <a class="blog-card-link" href="{{ $item['path'] }}">
                                Read the {{ $item['name'] }} page
                                <x-public::icon name="arrow-right" class="icon-inline" />
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </main>

    <x-public::contact-strip :profile="$profile" />
@endsection
