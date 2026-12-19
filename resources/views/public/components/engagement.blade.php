@props(['engagement'])

<section id="{{ $engagement['id'] }}" class="page-section">
    <div class="section-shell">
        <div class="section-intro" data-animate="fade">
            <p class="section-eyebrow">{{ $engagement['eyebrow'] }}</p>
            <h2 class="section-heading">{{ $engagement['heading'] }}</h2>
            <p class="section-copy">{{ $engagement['intro'] }}</p>
        </div>

        <div class="engage-grid" data-animate="stagger">
            @foreach ($engagement['paths'] as $path)
                <article class="engage-panel" data-animate-item>
                    <p class="engage-kicker">{{ $path['title'] }}</p>
                    <h3 class="engage-title">{{ $path['role'] }}</h3>
                    <p class="engage-summary">{{ $path['summary'] }}</p>
                    <ul class="detail-points">
                        @foreach ($path['points'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                    <div class="engage-action">
                        @if ($loop->first)
                            <x-public::button :href="$path['cta']['url']" variant="accent">
                                {{ $path['cta']['label'] }}
                                <x-public::icon name="arrow-right" class="icon-inline" />
                            </x-public::button>
                        @else
                            <x-public::button :href="$path['cta']['url']" variant="outline">
                                {{ $path['cta']['label'] }}
                                <x-public::icon name="arrow-right" class="icon-inline" />
                            </x-public::button>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
