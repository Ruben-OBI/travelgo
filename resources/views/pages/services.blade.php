
@extends('layouts.app')

@section('title', 'Nos services')
@section('description', 'Découvrez les services de TravelGo pour organiser vos voyages en toute sérénité.')

@section('content')

<!-- HERO -->
<section class="page-hero">
    <div class="container">
        <span>NOS PRESTATIONS</span>
        <h1>Nos services</h1>
        <p>Tout ce dont vous avez besoin pour préparer et profiter pleinement de votre voyage.</p>
    </div>
</section>

<!-- INTRODUCTION -->
<section class="services-intro section-padding">
    <div class="container">
        <span class="section-tag">VOYAGEZ SANS LIMITES</span>
        <h2>Nous prenons soin de chaque détail.</h2>
        <p>
            Chez TravelGo, nous mettons notre passion du voyage
            au service de vos envies. De la préparation au retour,
            nous vous accompagnons pour rendre chaque expérience
            agréable et inoubliable.
        </p>
    </div>
</section>

<!-- SERVICES -->
<section class="services-section">
    <div class="container">

        <div class="services-grid">

            <article class="service-card">
                <div class="service-icon">✈</div>
                <h3>Organisation de voyages</h3>
                <p>
                    Nous vous aidons à organiser vos séjours
                    selon vos envies, votre destination et votre budget.
                </p>
                <a href="{{ route('contact') }}">En savoir plus →</a>
            </article>

            <article class="service-card">
                <div class="service-icon">🏨</div>
                <h3>Réservation d'hôtels</h3>
                <p>
                    Profitez d'un hébergement confortable
                    pour rendre votre séjour encore plus agréable.
                </p>
                <a href="{{ route('contact') }}">En savoir plus →</a>
            </article>

            <article class="service-card">
                <div class="service-icon">🚘</div>
                <h3>Transport touristique</h3>
                <p>
                    Facilitez vos déplacements grâce à nos
                    solutions de transport et d'accompagnement.
                </p>
                <a href="{{ route('contact') }}">En savoir plus →</a>
            </article>

            <article class="service-card">
                <div class="service-icon">🌍</div>
                <h3>Circuits et excursions</h3>
                <p>
                    Explorez les lieux incontournables et
                    découvrez de nouvelles cultures.
                </p>
                <a href="{{ route('contact') }}">En savoir plus →</a>
            </article>

        </div>

    </div>
</section>

<!-- IMAGE SECTION -->
<section class="service-experience section-padding">
    <div class="container experience-container">

        <div class="experience-image">
            <img
                src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1000"
                alt="Magnifique paysage de voyage au bord d'un lac">
        </div>

        <div class="experience-content">
            <span class="section-tag">UNE EXPÉRIENCE UNIQUE</span>

            <h2>Votre voyage mérite une attention particulière.</h2>

            <p>
                Nous savons que chaque voyageur est différent.
                C'est pourquoi nous privilégions une approche
                personnalisée afin de vous proposer des expériences
                adaptées à vos attentes.
            </p>

            <a href="{{ route('contact') }}" class="btn btn-secondary">
                Préparer mon voyage →
            </a>
        </div>

    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container cta-content">
        <span>PRÊT À PARTIR ?</span>

        <h2>Faisons de votre prochain voyage<br>une expérience inoubliable.</h2>

        <p>Notre équipe est prête à vous accompagner.</p>

        <a href="{{ route('contact') }}" class="btn btn-cta">
            Contactez-nous →
        </a>
    </div>
</section>

@endsection
