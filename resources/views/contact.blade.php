@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<div class="container py-5">

    <!-- TITRE -->
    <h2 class="stats-section-title mb-4">
        <span class="line line-left"></span>
        <span class="title-background">Contactez-nous</span>
        <span class="line line-right"></span>
    </h2>

    <div class="row g-4">

        <!-- FORMULAIRE -->
        <div class="col-md-6">
            <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nom</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Votre nom" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Votre email" required>
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Sujet</label>
                    <input type="text" name="subject" id="subject" class="form-control" placeholder="Sujet" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" id="message" class="form-control" rows="5" placeholder="Votre message" required></textarea>
                </div>

                <button type="submit" class="btn btn-btp">Envoyer</button>
            </form>
        </div>

        <!-- INFORMATIONS & MAP -->
        <div class="col-md-6">

            <!-- Coordonnées -->
            <div class="contact-info mb-4">
                <h5>Nos coordonnées</h5>
                <p><i class="bi bi-geo-alt-fill me-2"></i>Adresse : 123 Rue BTP, Abidjan</p>
                <p><i class="bi bi-telephone-fill me-2"></i>Téléphone : +225 01 23 45 67 89</p>
                <p><i class="bi bi-envelope-fill me-2"></i>Email : contact@entreprise-btp.ci</p>
            </div>

            <!-- Google Map -->
            <div class="map-responsive">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!..." width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>

        </div>
    </div>
</div>
@endsection
