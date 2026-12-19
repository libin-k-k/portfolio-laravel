@props(['approach'])

<section id="{{ $approach['id'] }}" class="page-section page-section-alt">
    <div class="section-shell">
        <div class="section-intro" data-animate="fade">
            <p class="section-eyebrow">{{ $approach['eyebrow'] }}</p>
            <h2 class="section-heading">{{ $approach['heading'] }}</h2>
            <p class="section-copy">{{ $approach['intro'] }}</p>
        </div>

        <ol class="approach-list" data-animate="stagger">
            @foreach ($approach['steps'] as $step)
                <li class="approach-step" data-animate-item>
                    <p class="approach-number">{{ $step['number'] }}</p>
                    <h3 class="approach-title">{{ $step['title'] }}</h3>
                    <p class="approach-copy">{{ $step['copy'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
