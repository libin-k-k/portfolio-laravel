@extends('public.layouts.app')

@section('content')
    <x-public::navbar :navigation="$navigation" />

    <main id="main" class="blog-page">
        <div class="section-shell">
            <header class="blog-hero">
                <p class="section-eyebrow">Missing page</p>
                <h1 class="blog-title">This URL is not on the site</h1>
                <p class="blog-lead">
                    The page may have moved, or the address was typed with a mistake. Home still has the services, and the notes cover the same work in longer form.
                </p>
                <div class="blog-missing-actions">
                    <x-public::button href="/" variant="accent">Return home</x-public::button>
                    <x-public::button href="/blog" variant="outline">Read the backend notes</x-public::button>
                </div>
            </header>
        </div>
    </main>

    <x-public::contact-strip :profile="$profile" />
@endsection
