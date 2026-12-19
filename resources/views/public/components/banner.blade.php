@props(['banner'])

<section id="banner" class="banner" aria-label="{{ $banner['visual']['label'] }}">
    <div class="banner-glow" data-animate="parallax" aria-hidden="true"></div>
    <div class="banner-mist" aria-hidden="true"></div>

    <div class="banner-stage">
        <div class="banner-copy" data-animate="timeline">
            <div class="banner-copy-stack">
                @if (! empty($banner['eyebrow']))
                    <p class="banner-eyebrow">{{ $banner['eyebrow'] }}</p>
                @endif
                <h1 class="banner-title">
                    <span class="banner-title-line">{{ $banner['heading_line_1'] }}</span>
                    @if (! empty($banner['heading_line_2']))
                        <span class="banner-title-accent">{{ $banner['heading_line_2'] }}</span>
                    @endif
                </h1>
                <p class="banner-lead">{{ $banner['lead'] }}</p>
            </div>

            <div class="banner-actions">
                <x-public::button :href="$banner['primary']['url']" variant="light">
                    {{ $banner['primary']['label'] }}
                    <x-public::icon name="arrow-right" class="icon-inline" />
                </x-public::button>
                <x-public::button :href="$banner['secondary']['url']" variant="outline">
                    {{ $banner['secondary']['label'] }}
                </x-public::button>
            </div>
        </div>

        <div class="banner-visual" aria-hidden="true">
            <img
                class="banner-hand banner-hand-robot"
                src="{{ $banner['visual']['robot']['src'] }}"
                width="{{ $banner['visual']['robot']['width'] }}"
                height="{{ $banner['visual']['robot']['height'] }}"
                alt=""
                decoding="async"
                fetchpriority="high"
            >

            <img
                class="banner-hand banner-hand-human"
                src="{{ $banner['visual']['human']['src'] }}"
                width="{{ $banner['visual']['human']['width'] }}"
                height="{{ $banner['visual']['human']['height'] }}"
                alt=""
                decoding="async"
                fetchpriority="high"
            >
        </div>
    </div>
</section>
