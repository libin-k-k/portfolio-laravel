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

            @if ($posts === [])
                <p class="blog-empty">No notes are published yet. The service list on the home page still describes the work.</p>
            @else
                <div class="blog-index" data-animate="stagger">
                    @foreach ($posts as $index => $item)
                        <article @class(['blog-card', 'blog-card-featured' => $index === 0]) data-animate-item>
                            <p class="blog-card-topic">{{ $item['topic'] }}</p>
                            <h2 class="blog-card-title">
                                <a href="{{ $item['path'] }}">{{ $item['heading'] }}</a>
                            </h2>
                            <p class="blog-card-excerpt">{{ $item['excerpt'] }}</p>
                            <p class="blog-card-meta">
                                <time datetime="{{ $item['published_at'] }}">{{ $item['published_label'] }}</time>
                                <span aria-hidden="true">·</span>
                                <span>{{ $item['reading_minutes'] }} min read</span>
                            </p>
                            <a class="blog-card-link" href="{{ $item['path'] }}">
                                Read {{ $item['heading'] }}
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
