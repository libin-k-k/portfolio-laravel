@props(['writing'])

<section id="{{ $writing['id'] }}" class="page-section page-section-alt">
    <div class="section-shell">
        <div class="section-intro" data-animate="fade">
            <p class="section-eyebrow">{{ $writing['eyebrow'] }}</p>
            <h2 class="section-heading">{{ $writing['heading'] }}</h2>
            <p class="section-copy">{{ $writing['intro'] }}</p>
        </div>

        <div class="writing-list" data-animate="stagger">
            @foreach ($writing['posts'] as $item)
                <article class="blog-card" data-animate-item>
                    <p class="blog-card-topic">{{ $item['topic'] }}</p>
                    <h3 class="blog-card-title">
                        <a href="{{ $item['path'] }}">{{ $item['heading'] }}</a>
                    </h3>
                    <p class="blog-card-excerpt">{{ $item['excerpt'] }}</p>
                    <p class="blog-card-meta">
                        <time datetime="{{ $item['published_at'] }}">{{ $item['published_label'] }}</time>
                        <span aria-hidden="true">·</span>
                        <span>{{ $item['reading_minutes'] }} min read</span>
                    </p>
                </article>
            @endforeach
        </div>

        <p class="writing-more">
            <a class="blog-card-link" href="{{ $writing['more']['url'] }}">
                {{ $writing['more']['label'] }}
                <x-public::icon name="arrow-right" class="icon-inline" />
            </a>
        </p>
    </div>
</section>
