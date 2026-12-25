@props(['flow'])

<figure class="sequence-flow">
    <figcaption class="cycle-diagram-caption">{{ $flow['caption'] }}</figcaption>
    <ol class="sequence-flow-steps">
        @foreach ($flow['steps'] as $step)
            <li class="sequence-flow-step">
                <span class="cycle-node-kicker">{{ $step['actor'] }}</span>
                <span class="cycle-node-detail">{{ $step['detail'] }}</span>
            </li>
        @endforeach
    </ol>
</figure>
