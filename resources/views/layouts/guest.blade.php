<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:image" content="{{ asset('images/studybuddy-logo.png') }}">
    <title>@yield('title', $title ?? 'Masuk') — StudyBuddy</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studybuddy.css') }}?v={{ filemtime(public_path('css/studybuddy.css')) }}">
</head>

<body>
    <div id="sb-toast-region" class="sb-toast-region" aria-live="polite"></div>

    @yield('content')

    <script src="{{ asset('js/studybuddy.js') }}?v={{ filemtime(public_path('js/studybuddy.js')) }}" defer></script>
    @stack('scripts')
</body>

</html>
