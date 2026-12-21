@props(['services'])

<section id="{{ $services['id'] }}" class="page-section">
    <div class="section-shell">
        <div class="section-intro" data-animate="fade">
            <p class="section-eyebrow">{{ $services['eyebrow'] }}</p>
            <h2 class="section-heading">{{ $services['heading'] }}</h2>
            <p class="section-copy">{{ $services['intro'] }}</p>
        </div>

        <div class="service-list" data-animate="stagger">
            @foreach ($services['items'] as $item)
                <article class="service-row" data-animate-item>
                    <p class="service-number">{{ $item['number'] }}</p>
                    <div class="service-body">
                        <h3 class="service-title">{{ $item['title'] }}</h3>
                        <p class="service-summary">{{ $item['summary'] }}</p>
                        <ul class="detail-points">
                            @foreach ($item['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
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
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
