@props(['label'])

<figure class="zoom-diagram" x-data="diagramZoom">
    <div class="zoom-diagram-toolbar">
        <p class="zoom-diagram-label">{{ $label }} <span x-text="level + '%'">100%</span></p>
        <div class="zoom-diagram-actions">
            <button type="button" class="zoom-diagram-button" @click="zoomOut" aria-label="Zoom out">
                <x-public::icon name="zoom-out" class="icon" />
            </button>
            <button type="button" class="zoom-diagram-button" @click="reset" aria-label="Reset zoom">
                <x-public::icon name="rotate-ccw" class="icon" />
            </button>
            <button type="button" class="zoom-diagram-button" @click="zoomIn" aria-label="Zoom in">
                <x-public::icon name="zoom-in" class="icon" />
            </button>
        </div>
    </div>
    <div class="zoom-diagram-viewport">
        <div class="zoom-diagram-canvas" :class="'diagram-zoom-' + level">
            {{ $slot }}
        </div>
    </div>
</figure>
