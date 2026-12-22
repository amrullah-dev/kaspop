<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - KasPop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@500;600;700&family=Space+Grotesk:wght@700&display=swap">
    <link rel="stylesheet" href="{{ App\Support\Icons::stylesheetUrl() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="page">
        @if (session('status'))
            <p class="toast" role="status">{{ session('status') }}</p>
        @endif

        @if (session('error'))
            <p class="toast toast--error" role="alert">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
