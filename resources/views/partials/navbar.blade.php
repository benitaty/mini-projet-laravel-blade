<header class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('accueil') }}" class="brand">
            LaravelStudio <span class="brand-badge">Blade</span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('accueil') }}" class="{{ request()->routeIs('accueil') ? 'active' : '' }}">Accueil</a>
            <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            @auth
                <a href="/dashboard">Tableau de bord</a>
            @else
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Connexion</a>
            @endauth
        </nav>
    </div>
</header>