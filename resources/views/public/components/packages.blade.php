@props(['packages', 'skills'])

<section id="{{ $packages['id'] }}" class="page-section page-section-alt">
    <div class="section-shell">
        <div class="section-intro" data-animate="fade">
            <p class="section-eyebrow">{{ $packages['eyebrow'] }}</p>
            <h2 class="section-heading">{{ $packages['heading'] }}</h2>
            <p class="section-copy">{{ $packages['intro'] }}</p>
        </div>

        <div class="package-grid" data-animate="stagger">
            @foreach ($packages['items'] as $item)
                <a class="package-card" href="{{ $item['url'] }}" data-animate-item>
                    <span class="package-name">{{ $item['name'] }}</span>
                    <span class="package-summary">{{ $item['summary'] }}</span>
                </a>
            @endforeach
        </div>

        <div class="skills-block" data-animate="fade">
            <p class="section-eyebrow">Technical skills</p>
            <div class="skills-marquee">
                <div class="skills-marquee-track">
                    <ul class="skills-list">
                        @foreach ($skills as $skill)
                            <li>{{ $skill }}</li>
                        @endforeach
                    </ul>
                    <ul class="skills-list" aria-hidden="true">
                        @foreach ($skills as $skill)
                            <li>{{ $skill }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
