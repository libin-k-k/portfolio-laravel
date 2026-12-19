@props(['experience'])

<section id="{{ $experience['id'] }}" class="page-section">
    <div class="section-shell">
        <div class="section-intro" data-animate="fade">
            <p class="section-eyebrow">{{ $experience['eyebrow'] }}</p>
            <h2 class="section-heading">{{ $experience['heading'] }}</h2>
            <p class="section-copy">{{ $experience['intro'] }}</p>
        </div>

        <ol class="role-list" data-animate="stagger">
            @foreach ($experience['roles'] as $role)
                <li class="role-card" data-animate-item>
                    <div class="role-meta">
                        <p class="role-focus">{{ $role['focus'] }}</p>
                        <p class="role-title">{{ $role['title'] }}</p>
                        <p class="role-company">{{ $role['company'] }}</p>
                        <p class="role-period">{{ $role['period'] }}</p>
                        <p class="role-place">{{ $role['place'] }}</p>
                    </div>
                    <ul class="detail-points">
                        @foreach ($role['points'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ol>
    </div>
</section>
