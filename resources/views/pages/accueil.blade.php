
@extends('layouts.app')

@section('title', 'Accueil')
@section('description', 'Explorez les plus belles destinations du monde avec TravelGo et vivez des expériences inoubliables.')

@section('content')

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-overlay"></div>

    <div class="container hero-content">
        <span class="hero-tag">✦ LE MONDE VOUS ATTEND</span>

        <h1>
            Explorez le monde,<br>
            <span>vivez l'aventure.</span>
        </h1>

        <p>
            Découvrez des destinations exceptionnelles,
            vivez des expériences uniques et créez des
            souvenirs qui resteront gravés à jamais.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('destinations') }}" class="btn btn-primary">
                Explorer les destinations →
            </a>

            <a href="{{ route('apropos') }}" class="btn btn-outline">
                Découvrir TravelGo
            </a>
        </div>

        <div class="hero-note">
            <span>✦</span> Votre prochaine aventure commence ici.
        </div>
    </div>
</section>


<!-- DESTINATIONS SECTION -->
<section class="destinations-section section-padding">

    <div class="container">

        <div class="section-header">
            <div>
                <span class="section-tag">NOS COUPS DE CŒUR</span>
                <h2>Des destinations qui<br>font rêver.</h2>
            </div>

            <a href="{{ route('destinations') }}" class="text-link">
                Toutes les destinations →
            </a>
        </div>

        <div class="destination-grid">

            <article class="destination-card">
                <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800"
                     alt="Paysage tropical de Bali">

                <div class="destination-info">
                    <span>🇮🇩 Indonésie</span>
                    <h3>Bali</h3>
                    <p>Entre plages paradisiaques et nature luxuriante.</p>
                </div>
            </article>

            <article class="destination-card">
                <img src="https://images.unsplash.com/photo-1533105079780-92b9be482077?w=800"
                     alt="Maisons blanches de Santorin">

                <div class="destination-info">
                    <span>🇬🇷 Grèce</span>
                    <h3>Santorin</h3>
                    <p>Un paysage spectaculaire au bord de la mer Égée.</p>
                </div>
            </article>

            <article class="destination-card">
                <img src="https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800"
                     alt="Île paradisiaque aux Maldives">

                <div class="destination-info">
                    <span>🇲🇻 Maldives</span>
                    <h3>Maldives</h3>
                    <p>Le paradis idéal pour une escapade inoubliable.</p>
                </div>
            </article>

        </div>
    </div>
</section>


<!-- WHY CHOOSE US -->
<section class="why-section section-padding">

    <div class="container why-container">

        <div class="why-text">
            <span class="section-tag">POURQUOI TRAVELGO ?</span>

            <h2>Voyagez l'esprit tranquille.</h2>

            <p>
                Nous croyons que chaque voyage est une nouvelle
                histoire à raconter. Notre mission est de rendre
                vos aventures simples, agréables et mémorables.
            </p>

            <a href="{{ route('services') }}" class="btn btn-secondary">
                Découvrir nos services →
            </a>
        </div>

        <div class="why-features">

            <div class="feature-item">
                <div class="feature-icon">✈</div>
                <div>
                    <h3>Voyages personnalisés</h3>
                    <p>Des expériences adaptées à vos envies.</p>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-icon">🌍</div>
                <div>
                    <h3>Destinations exceptionnelles</h3>
                    <p>Explorez les plus beaux endroits du monde.</p>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-icon">🤝</div>
                <div>
                    <h3>Accompagnement</h3>
                    <p>Nous vous accompagnons à chaque étape.</p>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- CALL TO ACTION -->
<section class="cta-section">
    <div class="container cta-content">
        <span>VOTRE PROCHAINE AVENTURE</span>

        <h2>Le monde est vaste.<br>Ne restez pas au même endroit.</h2>

        <p>Préparez dès aujourd'hui votre prochaine escapade.</p>

        <a href="{{ route('contact') }}" class="btn btn-cta">
            Parlons de votre voyage →
        </a>
    </div>
</section>

@endsection
