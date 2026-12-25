@props(['diagram'])

<figure class="architecture-diagram">
    <figcaption class="cycle-diagram-caption">{{ $diagram['caption'] }}</figcaption>

    @foreach ($diagram['layers'] as $layer)
        <section class="architecture-diagram-layer {{ ! empty($layer['core']) ? 'architecture-diagram-layer-core' : '' }}" aria-label="{{ $layer['label'] }}">
            <p class="cycle-node-kicker">{{ $layer['label'] }}</p>
            <div class="architecture-diagram-nodes architecture-diagram-nodes-{{ count($layer['nodes']) }}">
                @foreach ($layer['nodes'] as $node)
                    <article class="cycle-node {{ ! empty($node['core']) ? 'cycle-node-core' : '' }}">
                        <span class="cycle-node-label">{{ $node['label'] }}</span>
                        <span class="cycle-node-detail">{{ $node['detail'] }}</span>
                    </article>
                @endforeach
            </div>
        </section>
        @if (! empty($layer['arrow']))
            <p class="cycle-hex-arrow">{{ $layer['arrow'] }}</p>
        @endif
    @endforeach

    <p class="cycle-return">{{ $diagram['boundary'] }}</p>
</figure>
