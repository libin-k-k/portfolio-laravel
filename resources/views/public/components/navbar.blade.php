@props(['navigation'])

<header class="site-header" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="nav-shell mx-auto flex w-full items-center gap-3 px-4 sm:gap-4 sm:px-6 lg:px-8">
        <a class="nav-brand" href="{{ $navigation['brand_url'] }}" @if (($navigation['current_path'] ?? '') === '/') aria-current="page" @endif>
            <span class="nav-mark" aria-hidden="true">L</span>
            <span>{{ $navigation['brand'] }}</span>
        </a>

        <nav class="nav-desktop hidden flex-1 items-center justify-center gap-4 lg:flex" aria-label="Primary">
            @foreach ($navigation['links'] as $link)
                <a
                    class="nav-link"
                    href="{{ $link['url'] }}"
                    @if ($link['current'] ?? false) aria-current="page" @endif
                >{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden lg:block">
            <x-public::button :href="$navigation['cta']['url']" variant="accent">
                {{ $navigation['cta']['label'] }}
            </x-public::button>
        </div>

        <button
            type="button"
            class="nav-toggle ml-auto min-h-11 min-w-11"
            @click="open = ! open"
            :aria-expanded="open.toString()"
            aria-controls="mobile-nav"
        >
            <span x-show="! open">
                <x-public::icon name="menu" />
            </span>
            <span x-show="open" x-cloak>
                <x-public::icon name="x" />
            </span>
            <span class="sr-only">Open menu</span>
        </button>
    </div>

    <nav id="mobile-nav" class="nav-panel lg:hidden" x-show="open" x-cloak aria-label="Mobile">
        <div class="mx-auto flex w-full flex-col gap-2 px-4 pb-6 sm:px-6 lg:px-8">
            @foreach ($navigation['links'] as $link)
                <a
                    class="nav-link"
                    href="{{ $link['url'] }}"
                    @click="open = false"
                    @if ($link['current'] ?? false) aria-current="page" @endif
                >{{ $link['label'] }}</a>
            @endforeach
            <div class="nav-actions">
                <x-public::button :href="$navigation['cta']['url']" variant="accent">
                    {{ $navigation['cta']['label'] }}
                </x-public::button>
            </div>
        </div>
    </nav>
</header>
