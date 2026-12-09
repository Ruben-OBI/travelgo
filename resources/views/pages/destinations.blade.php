
@extends('layouts.app')

@section('title', 'Nos destinations')
@section('description', 'Découvrez notre sélection de destinations exceptionnelles avec TravelGo.')

@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <span>EXPLOREZ LE MONDE</span>
        <h1>Nos destinations</h1>
        <p>Des paysages magnifiques, des cultures fascinantes et des expériences inoubliables vous attendent.</p>
    </div>
</section>

<!-- DESTINATIONS -->
<section class="all-destinations section-padding">
    <div class="container">

        <div class="section-header">
            <div>
                <span class="section-tag">NOS SÉLECTIONS</span>
                <h2>Où souhaitez-vous<br>partir ?</h2>
            </div>
            <p class="destination-count">06 destinations à découvrir</p>
        </div>

        <div class="destination-list">

            <article class="travel-card">
                <div class="travel-image">
                    <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=900" alt="Bali">
                    <span class="travel-badge">Populaire</span>
                </div>
                <div class="travel-details">
                    <span class="travel-location">🇮🇩 Indonésie</span>
                    <h3>Bali</h3>
                    <p>Des plages magnifiques, des temples traditionnels et une nature exceptionnelle.</p>
                    <div class="travel-bottom">
                        <div>
                            <small>À partir de</small>
                            <strong>450 €</strong>
                        </div>
                        <a href="{{ route('destination.show', 'bali') }}" class="travel-link">Découvrir →</a>
                    </div>
                </div>
            </article>

            <article class="travel-card">
                <div class="travel-image">
                    <img src="https://images.unsplash.com/photo-1533105079780-92b9be482077?w=900" alt="Santorin">
                </div>
                <div class="travel-details">
                    <span class="travel-location">🇬🇷 Grèce</span>
                    <h3>Santorin</h3>
                    <p>Découvrez les maisons blanches, les eaux bleues et les magnifiques couchers de soleil.</p>
                    <div class="travel-bottom">
                        <div>
                            <small>À partir de</small>
                            <strong>550 €</strong>
                        </div>
                        <a href="{{ route('destination.show', 'santorin') }}" class="travel-link">Découvrir →</a>
                    </div>
                </div>
            </article>

            <article class="travel-card">
                <div class="travel-image">
                    <img src="https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=900" alt="Maldives">
                </div>
                <div class="travel-details">
                    <span class="travel-location">🇲🇻 Maldives</span>
                    <h3>Maldives</h3>
                    <p>Profitez d'un séjour exceptionnel dans un environnement paradisiaque.</p>
                    <div class="travel-bottom">
                        <div>
                            <small>À partir de</small>
                            <strong>850 €</strong>
                        </div>
                        <a href="{{ route('destination.show', 'maldives') }}" class="travel-link">Découvrir →</a>
                    </div>
                </div>
            </article>

            <article class="travel-card">
                <div class="travel-image">
                    <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=900" alt="Suisse">
                </div>
                <div class="travel-details">
                    <span class="travel-location">🇨🇭 Suisse</span>
                    <h3>Interlaken</h3>
                    <p>Des montagnes impressionnantes et des paysages naturels à couper le souffle.</p>
                    <div class="travel-bottom">
                        <div>
                            <small>À partir de</small>
                            <strong>600 €</strong>
                        </div>
                        <a href="{{ route('destination.show', 'interlaken') }}" class="travel-link">Découvrir →</a>
                    </div>
                </div>
            </article>

            <article class="travel-card">
                <div class="travel-image">
                    <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=900" alt="Dubaï">
                </div>
                <div class="travel-details">
                    <span class="travel-location">🇦🇪 Émirats arabes unis</span>
                    <h3>Dubaï</h3>
                    <p>Entre modernité, architecture spectaculaire et aventures dans le désert.</p>
                    <div class="travel-bottom">
                        <div>
                            <small>À partir de</small>
                            <strong>500 €</strong>
                        </div>
                        <a href="{{ route('destination.show', 'dubai') }}" class="travel-link">Découvrir →</a>
                    </div>
                </div>
            </article>

            <article class="travel-card">
                <div class="travel-image">
                    <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=900" alt="Paris">
                </div>
                <div class="travel-details">
                    <span class="travel-location">🇫🇷 France</span>
                    <h3>Paris</h3>
                    <p>Découvrez la ville lumière, ses monuments et son charme incomparable.</p>
                    <div class="travel-bottom">
                        <div>
                            <small>À partir de</small>
                            <strong>400 €</strong>
                        </div>
                        <a href="{{ route('destination.show', 'paris') }}" class="travel-link">Découvrir →</a>
                    </div>
                </div>
            </article>

        </div>

        <div class="destination-cta">
            <h2>Vous avez une destination en tête ?</h2>
            <p>Contactez-nous pour organiser votre prochaine aventure.</p>
            <a href="{{ route('contact') }}" class="btn btn-primary">Préparer mon voyage →</a>
        </div>

    </div>
</section>

@endsection
