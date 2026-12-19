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

            @if ($tutorials === [])
                <p class="blog-empty">No tutorials are published yet. The package list on the home page still names the work.</p>
            @else
                <div class="tutorial-index" data-animate="stagger">
                    @foreach ($tutorials as $item)
                        <article class="blog-card" data-animate-item>
                            <p class="blog-card-topic">{{ $item['topic'] }}</p>
                            <h2 class="blog-card-title">
                                <a href="{{ $item['path'] }}">{{ $item['heading'] }}</a>
                            </h2>
                            <p class="blog-card-excerpt">{{ $item['excerpt'] }}</p>
                            <p class="blog-card-meta">{{ $item['package'] }}</p>
                            <a class="blog-card-link" href="{{ $item['path'] }}">
                                Read the {{ $item['package'] }} tutorial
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
