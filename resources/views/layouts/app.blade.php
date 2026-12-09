
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | TravelGo</title>

    <meta name="description" content="@yield('description', 'TravelGo, votre partenaire pour découvrir le monde.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- NAVIGATION -->
    <header class="header">
        <nav class="navbar container">

            <a href="{{ route('accueil') }}" class="logo">
                Travel<span>Go.</span>
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul class="nav-links" id="navLinks">
                <li>
                    <a href="{{ route('accueil') }}"
                       class="{{ request()->routeIs('accueil') ? 'active' : '' }}">
                        Accueil
                    </a>
                </li>

                <li>
                    <a href="{{ route('destinations') }}"
                       class="{{ request()->routeIs('destinations') ? 'active' : '' }}">
                        Destinations
                    </a>
                </li>

                <li>
                    <a href="{{ route('services') }}"
                       class="{{ request()->routeIs('services') ? 'active' : '' }}">
                        Services
                    </a>
                </li>

                <li>
                    <a href="{{ route('apropos') }}"
                       class="{{ request()->routeIs('apropos') ? 'active' : '' }}">
                        À propos
                    </a>
                </li>

                <li>
                    <a href="{{ route('contact') }}" class="nav-contact">
                        Contactez-nous
                    </a>
                </li>
            </ul>

        </nav>
    </header>

    <!-- CONTENU DES PAGES -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-content">

            <div class="footer-brand">
                <a href="{{ route('accueil') }}" class="logo">
                    Travel<span>Go.</span>
                </a>

                <p>
                    Découvrez le monde, vivez des expériences
                    inoubliables et créez vos plus beaux souvenirs.
                </p>
            </div>

            <div class="footer-links">
                <h3>Navigation</h3>
                <a href="{{ route('accueil') }}">Accueil</a>
                <a href="{{ route('destinations') }}">Destinations</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('apropos') }}">À propos</a>
            </div>

            <div class="footer-links">
                <h3>Contact</h3>
                <a href="{{ route('contact') }}">Nous contacter</a>
                <p>contact@travelgo.com</p>
                <p>+242 06 000 00 00</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} TravelGo. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
