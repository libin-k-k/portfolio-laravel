<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('public.partials.seo')
    @vite([
        'resources/css/public.css',
        'resources/js/public/main.js',
        'resources/js/public/chat.js',
    ])
</head>
<body class="bg-canvas font-sans text-ink antialiased">
    <a class="skip-link" href="#main">Skip to content</a>
    @yield('content')
</body>
</html>
