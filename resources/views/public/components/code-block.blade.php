@props([
    'code',
    'label' => null,
    'language' => 'bash',
])

<div class="code-block" x-data="copySnippet">
    <div class="code-toolbar">
        <p class="code-label">{{ $label ?? $language }}</p>
        <button
            type="button"
            class="code-copy"
            @click="copyFrom($refs.code)"
            aria-label="Copy {{ $label ?? 'code' }}"
        >
            <span x-text="status === 'copied' ? 'Copied' : (status === 'failed' ? 'Copy failed' : 'Copy')">Copy</span>
        </button>
    </div>
    <pre class="code-pre" x-ref="code" data-lenis-prevent-horizontal tabindex="0"><code>{{ $code }}</code></pre>
</div>
