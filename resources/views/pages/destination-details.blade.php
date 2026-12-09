
@extends('layouts.app')

@section('title', $destination['name'] . ' | TravelGo')
@section('description', $destination['description'])

@section('content')

<!-- HERO DESTINATION -->
<section class="destination-detail-hero"
    style="background-image: linear-gradient(rgba(16,42,67,.55), rgba(16,42,67,.55)), url('{{ $destination['image'] }}')">

    <div class="container">
        <a href="{{ route('destinations') }}" class="back-link">
            ← Retour aux destinations
        </a>

        <span class="section-tag">{{ $destination['flag'] }} {{ $destination['country'] }}</span>

        <h1>{{ $destination['name'] }}</h1>

        <p>Découvrez une destination exceptionnelle avec TravelGo.</p>
    </div>
</section>

<!-- INFORMATIONS DESTINATION -->
<section class="destination-detail-section">
    <div class="container">

        <div class="detail-grid">

            <div class="detail-main">
                <span class="section-tag">DÉCOUVREZ LA DESTINATION</span>

                <h2>Bienvenue à {{ $destination['name'] }}</h2>

                <p class="detail-description">
                    {{ $destination['description'] }}
                </p>

                <h3>Les expériences à ne pas manquer</h3>

                <div class="highlight-list">
                    @foreach($destination['highlights'] as $highlight)
                        <div class="highlight-item">
                            <span>✓</span>
                            <p>{{ $highlight }}</p>
                        </div>
                    @endforeach
                </div>

            </div>

            <aside class="detail-sidebar">

                <div class="detail-price-card">
                    <span class="section-tag">VOTRE PROCHAINE AVENTURE</span>

                    <h3>{{ $destination['name'] }}</h3>

                    <div class="detail-price">
                        <small>À partir de</small>
                        <strong>{{ $destination['price'] }}</strong>
                    </div>

                    <div class="detail-info">
                        <div>
                            <span>Meilleure période</span>
                            <strong>{{ $destination['period'] }}</strong>
                        </div>

                        <div>
                            <span>Durée conseillée</span>
                            <strong>{{ $destination['duration'] }}</strong>
                        </div>
                    </div>

                    <a href="{{ route('contact') }}?destination={{ urlencode($destination['name']) }}"
                       class="btn btn-primary detail-contact-btn">
                        Organiser mon voyage →
                    </a>

                    <p class="price-disclaimer">
                        Prix indicatif présenté à titre illustratif.
                        Contactez-nous pour obtenir une proposition adaptée.
                    </p>
                </div>

            </aside>

        </div>

    </div>
</section>

<!-- CTA -->
<section class="destination-detail-cta">
    <div class="container">
        <h2>Prêt à découvrir {{ $destination['name'] }} ?</h2>
        <p>TravelGo vous accompagne dans la préparation de votre prochaine aventure.</p>

        <a href="{{ route('contact') }}?destination={{ urlencode($destination['name']) }}"
           class="btn btn-primary">
            Contactez-nous →
        </a>
    </div>
</section>

@endsection
