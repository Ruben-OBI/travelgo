
@extends('layouts.app')

@section('title', 'Contact | TravelGo')
@section('description', 'Contactez TravelGo pour organiser votre prochain voyage.')

@section('content')

<section class="page-hero contact-hero">
    <div class="container">
        <span class="section-tag">Restons en contact</span>
        <h1>Parlons de votre prochain voyage.</h1>
        <p>Une question, une envie de voyager ou besoin d'un conseil ? Nous sommes là pour vous accompagner.</p>
    </div>
</section>

<section class="contact-section">
    <div class="container contact-grid">

        <div class="contact-info">
            <span class="section-tag">Nos coordonnées</span>
            <h2>Nous sommes à votre écoute.</h2>
            <p>
                Notre équipe est disponible pour répondre à vos questions
                et vous aider à préparer une expérience inoubliable.
            </p>

            <div class="contact-detail">
                <div class="contact-icon">✉</div>
                <div>
                    <h3>E-mail</h3>
                    <p>contact@travelgo.com</p>
                </div>
            </div>

            <div class="contact-detail">
                <div class="contact-icon">☎</div>
                <div>
                    <h3>Téléphone</h3>
                    <p>+242 06 000 00 00</p>
                </div>
            </div>

            <div class="contact-detail">
                <div class="contact-icon">⌖</div>
                <div>
                    <h3>Localisation</h3>
                    <p>Pointe-Noire, République du Congo</p>
                </div>
            </div>

            <div class="contact-note">
                <h3>Votre prochaine aventure commence ici.</h3>
                <p>Écrivez-nous et construisons ensemble votre prochain voyage.</p>
            </div>
        </div>

        <div class="contact-form-box">
            <h2>Envoyez-nous un message</h2>
            <p>Remplissez le formulaire ci-dessous.</p>

            <form action="#" method="POST" class="contact-form">
                @csrf

                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input type="text" id="name" name="name"
                           placeholder="Votre nom" required>
                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email"
                           placeholder="exemple@email.com" required>
                </div>

                <div class="form-group">
                    <label for="subject">Sujet</label>
                    <input type="text" id="subject" name="subject"
                           placeholder="Objet de votre message" required>
                </div>

                <div class="form-group">
                    <label for="message">Votre message</label>
                    <textarea id="message" name="message" rows="6"
                              placeholder="Écrivez votre message ici..." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Envoyer le message →
                </button>
            </form>
        </div>

    </div>
</section>

@endsection
