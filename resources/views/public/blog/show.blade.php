@extends('public.layouts.app')

@section('content')
    <x-public::navbar :navigation="$navigation" />

    <main id="main" class="blog-page">
        <div class="section-shell">
            <x-public::breadcrumbs :items="$breadcrumbs" />

            <div class="blog-show">
                <article class="blog-article">
                    <header class="blog-hero" data-animate="fade">
                        <p class="section-eyebrow">{{ $post['topic'] }}</p>
                        <h1 class="blog-title">{{ $post['heading'] }}</h1>
                        <p class="blog-lead">{{ $post['excerpt'] }}</p>
                        <p class="blog-card-meta">
                            <time datetime="{{ $post['published_at'] }}">{{ $post['published_label'] }}</time>
                            <span aria-hidden="true">·</span>
                            <span>{{ $post['reading_minutes'] }} min read</span>
                        </p>
                    </header>

                    <div class="blog-body">
                        @foreach ($post['body'] as $block)
                            @if ($block['type'] === 'h2')
                                <h2 class="blog-h2">{{ $block['text'] }}</h2>
                            @elseif ($block['type'] === 'ul')
                                <ul class="blog-list">
                                    @foreach ($block['items'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @elseif (isset($block['parts']))
                                <p class="blog-copy">
                                    @foreach ($block['parts'] as $part)
                                        @if (isset($part['path']))
                                            <a class="blog-inline-link" href="{{ $part['path'] }}">{{ $part['text'] }}</a>
                                        @else
                                            {{ $part['text'] }}
                                        @endif
                                    @endforeach
                                </p>
                            @else
                                <p class="blog-copy">{{ $block['text'] }}</p>
                            @endif
                        @endforeach
                    </div>

                    <p class="blog-service-link">
                        <a href="{{ $post['service_url'] }}">Back to {{ $post['service_label'] }}</a>
                    </p>
                </article>

                @if ($related !== [])
                    <aside class="blog-related" aria-labelledby="related-notes">
                        <h2 id="related-notes" class="section-heading">Related notes</h2>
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
                    </aside>
                @endif
            </div>
        </div>
    </main>

    <x-public::contact-strip :profile="$profile" />
@endsection
