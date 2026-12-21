@props([
    'name',
    'id',
    'options' => [],
    'selected' => '',
    'searchable' => false,
    'compact' => false,
    'invalid' => false,
    'labelledby' => null,
    'describedby' => null,
    'searchLabel' => 'Search',
])

@php
    $dropdownOptions = collect($options)->map(function ($option) {
        if (is_array($option) && array_key_exists('code', $option)) {
            return [
                'value' => $option['code'],
                'label' => $option['label'],
                'short' => $option['flag'].' '.$option['dial'],
                'search' => strtolower($option['name'].' '.$option['code'].' '.$option['dial']),
            ];
        }

        return null;
    })->filter()->values();

    if ($dropdownOptions->isEmpty()) {
        $dropdownOptions = collect($options)->map(fn ($label, $value) => [
            'value' => (string) $value,
            'label' => (string) $label,
            'short' => (string) $label,
            'search' => strtolower((string) $label),
        ])->values();
    }

    $selectedValue = (string) $selected;
@endphp

<div
    class="custom-dropdown @if ($compact) custom-dropdown-compact @endif"
    x-data="customDropdown(@js($dropdownOptions->all()), @js($selectedValue), @js((bool) $searchable), @js((bool) $compact))"
    :class="{ 'is-enhanced': ready, 'is-open': open }"
    @click.outside="close()"
    @keydown.escape.stop="close(true)"
>
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        class="contact-input custom-dropdown-native"
        x-ref="native"
        :hidden="ready"
        @if ($labelledby) aria-labelledby="{{ $labelledby }}" @endif
        @if ($invalid) aria-invalid="true" @endif
        @if ($describedby) aria-describedby="{{ $describedby }}" @endif
    >
        @foreach ($dropdownOptions as $option)
            <option value="{{ $option['value'] }}" @selected($option['value'] === $selectedValue)>{{ $option['label'] }}</option>
        @endforeach
    </select>

    <button
        type="button"
        id="{{ $id }}-button"
        class="custom-dropdown-trigger"
        x-cloak
        x-ref="trigger"
        @click="toggle()"
        @keydown.arrow-down.prevent="openList(1)"
        @keydown.arrow-up.prevent="openList(-1)"
        aria-haspopup="listbox"
        :aria-expanded="open ? 'true' : 'false'"
        aria-controls="{{ $id }}-listbox"
        @if ($labelledby) aria-labelledby="{{ $labelledby }} {{ $id }}-button" @endif
        @if ($invalid) aria-invalid="true" @endif
        @if ($describedby) aria-describedby="{{ $describedby }}" @endif
    >
        <span class="custom-dropdown-value" x-text="selectedLabel()"></span>
        <x-public::icon name="chevron-down" class="custom-dropdown-chevron" />
    </button>

    <div
        class="custom-dropdown-panel"
        x-cloak
        x-show="open"
        x-transition.opacity.duration.150ms
    >
        @if ($searchable)
            <div class="custom-dropdown-search">
                <input
                    type="search"
                    class="custom-dropdown-search-input"
                    x-ref="search"
                    x-model="query"
                    @keydown.arrow-down.prevent="move(1)"
                    @keydown.arrow-up.prevent="move(-1)"
                    @keydown.enter.prevent="chooseActive()"
                    placeholder="Search country or code"
                    aria-label="{{ $searchLabel }}"
                    autocomplete="off"
                >
            </div>
        @endif

        <ul
            id="{{ $id }}-listbox"
            class="custom-dropdown-list"
            role="listbox"
            tabindex="-1"
            x-ref="list"
            data-lenis-prevent
            @keydown.arrow-down.prevent="move(1)"
            @keydown.arrow-up.prevent="move(-1)"
            @keydown.enter.prevent="chooseActive()"
            @keydown.home.prevent="moveToEdge('start')"
            @keydown.end.prevent="moveToEdge('end')"
            @if ($labelledby) aria-labelledby="{{ $labelledby }}" @endif
        >
            <template x-for="(option, index) in filteredOptions()" :key="option.value">
                <li
                    class="custom-dropdown-option"
                    role="option"
                    :id="'{{ $id }}-option-' + option.value"
                    :aria-selected="option.value === value ? 'true' : 'false'"
                    :class="{ 'is-selected': option.value === value, 'is-active': index === activeIndex }"
                    @click="choose(option.value)"
                    @mouseenter="activeIndex = index"
                >
                    <span class="custom-dropdown-option-label" x-text="option.label"></span>
                    <x-public::icon name="check" class="custom-dropdown-check" />
                </li>
            </template>
        </ul>

        <p class="custom-dropdown-empty" x-cloak x-show="filteredOptions().length === 0">No country matches that search.</p>
    </div>
</div>
