@props(['proof'])

<section class="proof-bar" aria-label="Practice snapshot">
    <div class="section-shell">
        <ul class="proof-list" data-animate="stagger">
            @foreach ($proof['items'] as $item)
                <li class="proof-item" data-animate-item>
                    <p class="proof-label">{{ $item['label'] }}</p>
                    <p class="proof-value">{{ $item['value'] }}</p>
                    <p class="proof-detail">{{ $item['detail'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
