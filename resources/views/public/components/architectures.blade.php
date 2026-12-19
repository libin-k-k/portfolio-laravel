@props(['architectures'])

<section id="{{ $architectures['id'] }}" class="page-section">
    <div class="section-shell">
        <div class="section-intro" data-animate="fade">
            <p class="section-eyebrow">{{ $architectures['eyebrow'] }}</p>
            <h2 class="section-heading">{{ $architectures['heading'] }}</h2>
            <p class="section-copy">{{ $architectures['intro'] }}</p>
        </div>

        <div class="architecture-home-grid" data-animate="stagger">
            @foreach ($architectures['items'] as $item)
                <a class="package-card" href="{{ $item['url'] }}" data-animate-item>
                    <span class="package-name">{{ $item['name'] }}</span>
                    <span class="package-summary">{{ $item['summary'] }}</span>
                </a>
            @endforeach
        </div>

        <p class="writing-more">
            <a class="blog-card-link" href="{{ $architectures['more']['url'] }}">
                {{ $architectures['more']['label'] }}
                <x-public::icon name="arrow-right" class="icon-inline" />
            </a>
        </p>
    </div>
</section>
