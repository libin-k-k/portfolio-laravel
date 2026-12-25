@props(['diagram'])

<div class="er-diagram">
    <p class="cycle-diagram-caption">{{ $diagram['caption'] }}</p>
    <div class="er-diagram-grid">
        @foreach ($diagram['entities'] as $entity)
            <article class="er-entity">
                <h3 class="cycle-node-label">{{ $entity['name'] }}</h3>
                <p class="cycle-node-detail">{{ $entity['detail'] }}</p>
                <ul class="er-entity-fields">
                    @foreach ($entity['fields'] as $field)
                        <li>{{ $field }}</li>
                    @endforeach
                </ul>
            </article>
        @endforeach
    </div>
    <ul class="blog-list">
        @foreach ($diagram['relations'] as $relation)
            <li>{{ $relation }}</li>
        @endforeach
    </ul>
</div>
