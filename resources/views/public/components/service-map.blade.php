@props(['diagram'])

<div class="service-map">
    <p class="cycle-diagram-caption">{{ $diagram['caption'] }}</p>

    @foreach ($diagram['bands'] as $band)
        <section class="service-map-band" aria-label="{{ $band['label'] }}">
            <p class="cycle-node-kicker">{{ $band['label'] }}</p>
            <div class="service-map-nodes">
                @foreach ($band['nodes'] as $node)
                    <article class="cycle-node {{ ! empty($node['core']) ? 'cycle-node-core' : '' }}">
                        <span class="cycle-node-label">{{ $node['label'] }}</span>
                        <span class="cycle-node-detail">{{ $node['detail'] }}</span>
                    </article>
                @endforeach
            </div>
            @if (! empty($band['arrow']))
                <p class="cycle-hex-arrow">{{ $band['arrow'] }}</p>
            @endif
        </section>
    @endforeach

    <ol class="service-map-calls">
        @foreach ($diagram['calls'] as $call)
            <li>
                <strong>{{ $call['from'] }} to {{ $call['to'] }}.</strong>
                {{ $call['detail'] }}
            </li>
        @endforeach
    </ol>
</div>
