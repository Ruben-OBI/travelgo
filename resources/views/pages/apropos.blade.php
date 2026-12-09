
@extends('layouts.app')

@section('title', 'À propos')
@section('description', 'Découvrez TravelGo, notre mission, notre vision et notre passion pour les voyages.')

@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <span>QUI SOMMES-NOUS ?</span>
        <h1>À propos de TravelGo</h1>
        <p>Notre passion est de vous faire découvrir le monde autrement.</p>
    </div>
</section>


<!-- PRESENTATION -->
<section class="about-intro section-padding">
    <div class="container about-intro-grid">

        <div class="about-image">
            <img
                src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1000"
                alt="Magnifique paysage de montagne">
        </div>

        <div class="about-text">
            <span class="section-tag">BIENVENUE CHEZ TRAVELGO</span>

            <h2>Le voyage est bien plus qu'un simple déplacement.</h2>

            <p>
                Chez TravelGo, nous sommes convaincus que voyager
                est une occasion unique de découvrir de nouveaux
                horizons, de rencontrer différentes cultures et
                de vivre des expériences extraordinaires.
            </p>

            <p>
                Nous avons imaginé une agence qui place les envies
                des voyageurs au centre de chaque expérience.
                Notre objectif est de rendre l'organisation de vos
                voyages plus simple et plus agréable.
            </p>

            <a href="{{ route('destinations') }}" class="btn btn-secondary">
                Explorer nos destinations →
            </a>
        </div>

    </div>
</section>


<!-- MISSION AND VISION -->
<section class="mission-section section-padding">
    <div class="container">

        <div class="section-heading-center">
            <span class="section-tag">NOTRE RAISON D'ÊTRE</span>
            <h2>Ce qui nous anime.</h2>
        </div>

        <div class="mission-grid">

            <div class="mission-card">
                <div class="mission-icon">🎯</div>
                <h3>Notre mission</h3>
                <p>
                    Faciliter l'organisation des voyages en proposant
                    des solutions adaptées aux envies et aux besoins
                    de chaque voyageur.
                </p>
            </div>

            <div class="mission-card">
                <div class="mission-icon">🌍</div>
                <h3>Notre vision</h3>
                <p>
                    Devenir une référence dans l'univers du voyage
                    en offrant des expériences accessibles,
                    enrichissantes et mémorables.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- OUR VALUES -->
<section class="values-section section-padding">
    <div class="container">

        <div class="section-heading-center">
            <span class="section-tag">NOS ENGAGEMENTS</span>
            <h2>Les valeurs qui nous définissent.</h2>
            <p>
                Chaque voyage est une promesse que nous souhaitons
                honorer avec sérieux et passion.
            </p>
        </div>

        <div class="values-grid">

            <div class="value-item">
                <span>🤝</span>
                <h3>Confiance</h3>
                <p>Construire une relation transparente avec nos voyageurs.</p>
            </div>

            <div class="value-item">
                <span>⭐</span>
                <h3>Qualité</h3>
                <p>Accorder de l'importance à chaque détail de votre expérience.</p>
            </div>

            <div class="value-item">
                <span>💡</span>
                <h3>Innovation</h3>
                <p>Imaginer des solutions pour simplifier vos voyages.</p>
            </div>

            <div class="value-item">
                <span>❤️</span>
                <h3>Passion</h3>
                <p>Partager notre amour de la découverte et de l'aventure.</p>
            </div>

        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-section">
    <div class="container cta-content">

        <span>ENSEMBLE, EXPLORONS LE MONDE</span>

        <h2>Votre prochaine histoire<br>commence avec TravelGo.</h2>

        <p>Faites le premier pas vers une nouvelle aventure.</p>

        <a href="{{ route('contact') }}" class="btn btn-cta">
            Contactez notre équipe →
        </a>

    </div>
</section>

@endsection
