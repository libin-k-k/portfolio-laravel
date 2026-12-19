@props(['diagram'])

<figure class="cycle-diagram cycle-diagram-{{ $diagram['layout'] }}">
    <figcaption class="cycle-diagram-caption">{{ $diagram['caption'] }}</figcaption>

    @if ($diagram['layout'] === 'hex')
        <div class="cycle-hex" aria-hidden="true">
            <div class="cycle-hex-row">
                @foreach ($diagram['inbound'] as $node)
                    <div class="cycle-node">
                        <span class="cycle-node-kicker">Inbound</span>
                        <span class="cycle-node-label">{{ $node['label'] }}</span>
                        <span class="cycle-node-detail">{{ $node['detail'] }}</span>
                    </div>
                @endforeach
            </div>
            <p class="cycle-hex-arrow">Ports into the core</p>
            <div class="cycle-node cycle-node-core">
                <span class="cycle-node-kicker">Center</span>
                <span class="cycle-node-label">{{ $diagram['center']['label'] }}</span>
                <span class="cycle-node-detail">{{ $diagram['center']['detail'] }}</span>
            </div>
            <p class="cycle-hex-arrow">Ports out to adapters</p>
            <div class="cycle-hex-row">
                @foreach ($diagram['outbound'] as $node)
                    <div class="cycle-node">
                        <span class="cycle-node-kicker">Outbound</span>
                        <span class="cycle-node-label">{{ $node['label'] }}</span>
                        <span class="cycle-node-detail">{{ $node['detail'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif ($diagram['layout'] === 'layers')
        <div class="cycle-layers" aria-hidden="true">
            @foreach ($diagram['bands'] as $index => $band)
                <div class="cycle-layer cycle-layer-{{ $index + 1 }}">
                    <span class="cycle-node-label">{{ $band['label'] }}</span>
                    <span class="cycle-node-detail">{{ $band['detail'] }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <ol class="cycle-track">
        @foreach ($diagram['steps'] as $step)
            <li class="cycle-step">
                <div class="cycle-node">
                    <span class="cycle-node-number">{{ $step['number'] }}</span>
                    <span class="cycle-node-label">{{ $step['label'] }}</span>
                    <span class="cycle-node-detail">{{ $step['detail'] }}</span>
                </div>
            </li>
        @endforeach
    </ol>

    <p class="cycle-return">{{ $diagram['return_label'] }}</p>
</figure>
