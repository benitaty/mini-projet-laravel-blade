<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Page' }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    @include('partials.navbar')
    <main class="container">
        <div class="contenu-principal">
            {{ $slot }}
        </div>
    </main>
    @include('partials.footer')
    @stack('scripts')
</body>
</html>
