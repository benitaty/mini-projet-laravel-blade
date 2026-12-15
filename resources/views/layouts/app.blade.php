<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniProjet Laravel | @yield('titre', 'Accueil')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    <main class="container">
        <div class="contenu-principal">
            @yield('contenu')
        </div>

        <aside class="sidebar">
            @section('sidebar')
                <h3>Infos rapides</h3>
                <p>Bienvenue sur notre mini-projet Laravel Blade.</p>
            @show
        </aside>
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>