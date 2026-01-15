@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

<!-- ================= SLIDER + DG ================= -->
<div class="container-fluid px-0 my-4">
    <div class="row g-4 align-items-stretch">

        <!-- SLIDER À GAUCHE -->
        <div class="col-md-8">
            <div id="btpCarousel" class="carousel slide slider-box h-100" 
                 data-bs-ride="carousel" data-bs-interval="4000">

                <div class="carousel-inner h-100">

                    <div class="carousel-item active h-100">
                        <img src="{{ asset('images/slider/slide1.jpg') }}" 
                             class="d-block w-100 slider-img" alt="">
                        <div class="carousel-caption">
                            <h1>Construction & Génie Civil</h1>
                            <p>Des ouvrages solides et durables</p>
                        </div>
                    </div>

                    <div class="carousel-item h-100">
                        <img src="{{ asset('images/slider/slide2.jpg') }}" 
                             class="d-block w-100 slider-img" alt="">
                        <div class="carousel-caption">
                            <h1>Travaux Publics</h1>
                            <p>Routes, VRD et infrastructures</p>
                        </div>
                    </div>

                    <div class="carousel-item h-100">
                        <img src="{{ asset('images/slider/slide3.jpg') }}" 
                             class="d-block w-100 slider-img" alt="">
                        <div class="carousel-caption">
                            <h1>Réhabilitation & Rénovation</h1>
                            <p>Redonner vie à vos ouvrages</p>
                        </div>
                    </div>

                </div>

                <button class="carousel-control-prev" type="button" 
                        data-bs-target="#btpCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" 
                        data-bs-target="#btpCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>
        </div>

        <!-- CADRE DG À DROITE -->
        <div class="col-md-4">
            <div class="dg-box text-center h-100">
                <img src="{{ asset('images/dg.jpg') }}" class="dg-photo mb-3" alt="Directeur Général">
                <h5 class="fw-bold mb-1">Nom du Directeur Général</h5>
                <p class="text-muted">Directeur Général</p>
                <a href="#" class="btn btn-outline-primary btn-sm mt-2">Mot du Directeur</a>
            </div>
        </div>

    </div>
</div>

<!-- ================= TEXTE SOUS SLIDER ================= -->
<div class="container-fluid px-0 my-5 text-center">
    <h2 class="fw-bold">Votre partenaire BTP de confiance</h2>
    <p class="lead">Bâtiment • Génie civil • Travaux publics</p>
</div>

<!-- ================= PDF À GAUCHE / PHOTO À DROITE FULL WIDTH ================= -->
<div class="container-fluid px-0 my-5">
    <div class="row g-0">

        <!-- PDF à gauche -->
        <div class="col-md-6 pe-2"> <!-- pe-2 = padding right pour espace entre PDF et photo -->
            <a href="{{ asset('documents/mon-document.pdf') }}" target="_blank" class="document-box">
                <div class="document-img-wrapper">
                    <img src="{{ asset('images/documents/doc1.jpg') }}" class="document-img" alt="Document BTP">
                    <span class="pdf-icon">PDF</span>
                </div>
            </a>
        </div>

        <!-- PHOTO à droite -->
        <div class="col-md-6 d-flex justify-content-end ps-2"> <!-- ps-2 = padding left -->
            <div class="photo-box photo-box-right">
                <img src="{{ asset('images/slider/slide1.jpg') }}" class="photo-img" alt="Nos réalisations">
                <p class="text-muted text-center">Le Directeur Général en visite sur les chantiers en cours</p>
            </div>
        </div>

    </div>
</div>
<!-- ========================= CHANTIERS EN COURS ========================= -->
<div class="container-fluid px-0 my-5">
    <div class="row g-4 justify-content-center">

        <!-- Chantier 1 -->
        <div class="col-md-4">
            <div class="chantier-box">
                <img src="{{ asset('images/chantier1.jpg') }}" class="chantier-img" alt="Chantier 1">
                <div class="chantier-text">
                    <h5 class="fw-bold text-center">Chantier 1</h5>
                    <a href="#" class="plus-details">Plus de détails</a>
                </div>
            </div>
        </div>

        <!-- Chantier 2 -->
        <div class="col-md-4">
            <div class="chantier-box">
                <img src="{{ asset('images/chantier2.jpg') }}" class="chantier-img" alt="Chantier 2">
                <div class="chantier-text">
                    <h5 class="fw-bold text-center">Chantier 2</h5>
                    <a href="#" class="plus-details">Plus de détails</a>
                </div>
            </div>
        </div>

        <!-- Chantier 3 -->
        <div class="col-md-4">
            <div class="chantier-box">
                <img src="{{ asset('images/chantier3.jpg') }}" class="chantier-img" alt="Chantier 3">
                <div class="chantier-text">
                    <h5 class="fw-bold text-center">Chantier 3</h5>
                    <a href="#" class="plus-details">Plus de détails</a>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ========================= STATISTIQUES ========================= -->
<section class="stats-section py-5">
    <div class="container text-center">
        <!-- TITRE ANIMÉ DE LA SECTION -->
        <h2 class="stats-section-title animate-title">
            <span class="line line-left"></span>
            <span class="title-background">STATISTIQUES DE ENTREPRISE BTP</span>
            <span class="line line-right"></span>
        </h2>
        <div class="row justify-content-center g-4">

            <!-- STAT 1 -->
            <div class="col-md-3 col-sm-6 stat-item">
                <div class="stat-title-wrapper">
                    <span class="stat-title-band" style="background-color:#f57c00;"></span>
                    <h5 class="stat-title">Chantiers réalisés</h5>
                </div>
                <svg class="stat-svg" viewBox="0 0 120 120">
                    <circle class="arc arc-main" cx="60" cy="60" r="50"
                        stroke-dasharray="235 314" stroke-dashoffset="0" style="stroke:#f57c00;" />
                    <circle class="arc arc-rest" cx="60" cy="60" r="50"
                        stroke-dasharray="79 314" stroke-dashoffset="-235" />
                    <text x="60" y="66" class="stat-text stat-main-text">75%</text>
                    <text x="60" y="66" class="stat-text stat-rest-text">25%</text>
                </svg>
            </div>

            <!-- STAT 2 -->
            <div class="col-md-3 col-sm-6 stat-item">
                <div class="stat-title-wrapper">
                    <span class="stat-title-band" style="background-color:#0d6efd;"></span>
                    <h5 class="stat-title">Projets en cours</h5>
                </div>
                <svg class="stat-svg" viewBox="0 0 120 120">
                    <circle class="arc arc-main" cx="60" cy="60" r="50"
                        stroke-dasharray="201 314" stroke-dashoffset="0" style="stroke:#0d6efd;" />
                    <circle class="arc arc-rest" cx="60" cy="60" r="50"
                        stroke-dasharray="113 314" stroke-dashoffset="-201" />
                    <text x="60" y="66" class="stat-text stat-main-text">64%</text>
                    <text x="60" y="66" class="stat-text stat-rest-text">36%</text>
                </svg>
            </div>

            <!-- STAT 3 -->
            <div class="col-md-3 col-sm-6 stat-item">
                <div class="stat-title-wrapper">
                    <span class="stat-title-band" style="background-color:#28a745;"></span>
                    <h5 class="stat-title">Clients satisfaits</h5>
                </div>
                <svg class="stat-svg" viewBox="0 0 120 120">
                    <circle class="arc arc-main" cx="60" cy="60" r="50"
                        stroke-dasharray="270 314" stroke-dashoffset="0" style="stroke:#28a745;" />
                    <circle class="arc arc-rest" cx="60" cy="60" r="50"
                        stroke-dasharray="44 314" stroke-dashoffset="-270" />
                    <text x="60" y="66" class="stat-text stat-main-text">86%</text>
                    <text x="60" y="66" class="stat-text stat-rest-text">14%</text>
                </svg>
            </div>

            <!-- STAT 4 -->
            <div class="col-md-3 col-sm-6 stat-item">
                <div class="stat-title-wrapper">
                    <span class="stat-title-band" style="background-color:#dc3545;"></span>
                    <h5 class="stat-title">Respect des délais</h5>
                </div>
                <svg class="stat-svg" viewBox="0 0 120 120">
                    <circle class="arc arc-main" cx="60" cy="60" r="50"
                        stroke-dasharray="188 314" stroke-dashoffset="0" style="stroke:#dc3545;" />
                    <circle class="arc arc-rest" cx="60" cy="60" r="50"
                        stroke-dasharray="126 314" stroke-dashoffset="-188" />
                    <text x="60" y="66" class="stat-text stat-main-text">60%</text>
                    <text x="60" y="66" class="stat-text stat-rest-text">40%</text>
                </svg>
            </div>

        </div>
    </div>
</section>



@endsection
