<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>@yield('title', 'Entreprise BTP')</title>

        <!-- Bootstrap 5 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

        <!-- style css -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <style>
            .footer-btp {
                background-color: #0b2c44;
            }

            .footer-title {
                color: #f7941d;
                margin-bottom: 15px;
            }

            .footer-links li {
                margin-bottom: 8px;
            }

            .footer-links a,
            .social-link {
                color: #ffffff;
                text-decoration: none;
            }

            .footer-links a:hover,
            .social-link:hover {
                color: #f7941d;
                text-decoration: underline;
            }

            .footer-btp input {
                border-radius: 0;
            }
        </style>

    </head>
    <body>
        <!-- BARRE INFO STYLE DOBM -->
        <div class="info-bar">
            <div class="info-left">: INFOS :</div>

            <div class="info-center">
                <div class="info-text">
                    🔔 Bienvenue sur le site de l’ENTREPRISE BTP ! Suivez nos actualités et offres spéciales.
                </div>
            </div>

            <!-- Visiteurs superposés à droite, sans cadre -->
            <div class="info-box">
                <div><span id="online-visitors">23 </span>Visites en ligne</div>
                <div><span id="total-visitors">105 </span>Visites au total</div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg navbar-btp">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="Entreprise BTP" class="navbar-logo">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-house-door-fill me-1"></i>Accueil</a>
                        </li>

                        <!-- DROPDOWN SERVICES -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-tools me-1"></i>Services
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                                <li><a class="dropdown-item" href="#">Construction</a></li>
                                <li><a class="dropdown-item" href="#">Rénovation</a></li>
                                <li><a class="dropdown-item" href="#">Maintenance</a></li>
                                <li><a class="dropdown-item" href="#">Consultation</a></li>
                            </ul>
                        </li>

                        <!-- DROPDOWN À PROPOS (MEGA-MENU SIMPLIFIÉ) -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-info-circle-fill me-1"></i>À propos
                            </a>
                            <ul class="dropdown-menu p-3" aria-labelledby="aboutDropdown" style="min-width: 250px;">
                                <li><a class="dropdown-item" href="#">Notre entreprise</a></li>
                                <li><a class="dropdown-item" href="#">Nos valeurs</a></li>
                                <li><a class="dropdown-item" href="#">Notre équipe</a></li>
                                <li><a class="dropdown-item" href="#">Nos certifications</a></li>
                            </ul>
                        </li>

                        <!-- DROPDOWN CONTACTS -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('contact') }}"><i class="bi bi-envelope-fill me-1"></i>Contacts</a>
                        </li>

                        <!-- AUTRES -->
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-person-fill me-1"></i>Connexion</a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

        @include('partials.footer')

        <!-- <footer class="bg-dark text-white text-center py-3">
            © {{ date('Y') }} Entreprise BTP - Tous droits réservés
        </footer> -->

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            // Désactive le hover sur les petits écrans
            document.addEventListener("DOMContentLoaded", function () {
                function toggleDropdownOnHover() {
                    const dropdowns = document.querySelectorAll('.navbar-btp .dropdown');
                    dropdowns.forEach(function(dropdown) {
                        dropdown.addEventListener('mouseenter', function() {
                            if(window.innerWidth > 992) { // desktop uniquement
                                const menu = dropdown.querySelector('.dropdown-menu');
                                menu.classList.add('show');
                            }
                        });
                        dropdown.addEventListener('mouseleave', function() {
                            if(window.innerWidth > 992) {
                                const menu = dropdown.querySelector('.dropdown-menu');
                                menu.classList.remove('show');
                            }
                        });
                    });
                }

                toggleDropdownOnHover();

                // Mise à jour au resize
                window.addEventListener('resize', toggleDropdownOnHover);
            });
        </script>

    </body>
</html>
