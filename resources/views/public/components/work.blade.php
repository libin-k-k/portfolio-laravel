@props(['work'])

<section id="{{ $work['id'] }}" class="page-section">
    <div class="section-shell">
        <div class="section-intro" data-animate="fade">
            <p class="section-eyebrow">{{ $work['eyebrow'] }}</p>
            <h2 class="section-heading">{{ $work['heading'] }}</h2>
            <p class="section-copy">{{ $work['intro'] }}</p>
        </div>

        <div class="project-grid" data-animate="stagger">
            @foreach ($work['projects'] as $project)
                <article class="project-card" data-animate-item>
                    <div class="project-head">
                        <p class="project-type">{{ $project['type'] }}</p>
                        @if (! empty($project['path']))
                            <a class="project-name" href="{{ $project['path'] }}">
                                {{ $project['name'] }}
                            </a>
                        @elseif ($project['url'])
                            <a class="project-name" href="{{ $project['url'] }}" rel="noopener noreferrer" target="_blank">
                                {{ $project['name'] }}
                            </a>
                        @else
                            <h3 class="project-name">{{ $project['name'] }}</h3>
                        @endif
                        <p class="project-stack">{{ $project['stack'] }}</p>
                    </div>
                    <p class="project-summary">{{ $project['summary'] }}</p>
                    <ul class="detail-points">
                        @foreach ($project['points'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>
