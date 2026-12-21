@props(['industries'])

<section id="{{ $industries['id'] }}" class="page-section page-section-alt">
    <div class="section-shell">
        <div class="section-intro" data-animate="fade">
            <p class="section-eyebrow">{{ $industries['eyebrow'] }}</p>
            <h2 class="section-heading">{{ $industries['heading'] }}</h2>
            <p class="section-copy">{{ $industries['intro'] }}</p>
        </div>

        <div class="industry-grid" data-animate="stagger">
            @foreach ($industries['items'] as $item)
                <article class="industry-item" data-animate-item>
                    <h3 class="industry-title">{{ $item['title'] }}</h3>
                    <p class="industry-summary">{{ $item['summary'] }}</p>
                    @if (! empty($item['page_path']))
                        <a class="blog-card-link" href="{{ $item['page_path'] }}">
                            {{ $item['page_label'] }}
                            <x-public::icon name="arrow-right" class="icon-inline" />
                        </a>
                    @endif
                    @if (! empty($item['blog_path']))
                        <a class="blog-card-link" href="{{ $item['blog_path'] }}">
                            {{ $item['blog_label'] }}
                            <x-public::icon name="arrow-right" class="icon-inline" />
                        </a>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
