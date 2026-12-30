<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Récupérer les données
$featuredTeam = getFeaturedTeamMembers(3);
if (empty($featuredTeam)) {
    $featuredTeam = [[
        'name' => 'Papi Medoune Ndiaye',
        'role' => 'PDG & Réalisateur Audiovisuel',
        'bio' => 'Réalisateur, caméraman, photographe professionnel et spécialiste des films institutionnels, documentaires et couvertures événementielles.',
        'image' => 'image/WhatsApp Image 2026-12-13 at 15.19.55 (4).jpeg',
    ]];
}
$recentProductions = getRecentProductions(4);
$upcomingEvents = getUpcomingEvents(3);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="P Record International - Audiovisuel • Production • Création digitale • Événementiel. Toujours à la recherche de la perfection.">
    <title>P Record International - Audiovisuel • Production • Création digitale • Événementiel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=20261222-mobile-fix-1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
</head>
<body class="home-page">
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="index.php" class="logo">
                    <img src="image/logo.png" alt="P Record Logo" onerror="this.hidden=true">
                    <span class="logo-text">P Record International</span>
                </a>
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="index.php" class="active">Accueil</a></li>
                    <li><a href="artistes.php">Notre Équipe</a></li>
                    <li><a href="productions.php">Productions</a></li>
                    <li><a href="evenements.php">Événements</a></li>
                    <li><a href="rendez-vous.php">Rendez-vous</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="#realisations">Réalisations</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Fond diaporama pleine page (style yombalmarket) -->
    <div class="home-page__bg home-page__bg--slideshow" aria-hidden="true" data-home-slideshow data-interval="5000">
        <div class="home-page__track" data-home-track>
            <div class="home-page__slide" style="background-image:url('image/precord-hero-signature.jpg')"></div>
            <div class="home-page__slide" style="background-image:url('image/precord-audiovisual-production.jpg')"></div>
            <div class="home-page__slide" style="background-image:url('image/precord-digital-creation.jpg')"></div>
            <div class="home-page__slide" style="background-image:url('image/precord-brand-ecosystem.jpg')"></div>
            <div class="home-page__slide" style="background-image:url('image/precord-event-production.jpg')"></div>
            <div class="home-page__slide" style="background-image:url('image/precord-studio-portrait.jpg')"></div>
            <!-- Clone de la 1ère image pour boucle fluide -->
            <div class="home-page__slide" style="background-image:url('image/precord-hero-signature.jpg')"></div>
        </div>
    </div>

    <div class="home-page__content">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="container">
                <h1 class="hero-title">
                    <span style="display: flex; align-items: baseline; gap: 0.3em;">
                        <span class="hero-p">P</span>
                        <span class="hero-record">Record</span>
                    </span>
                    <span class="hero-international">International</span>
                </h1>
                <p class="hero-subtitle">Audiovisuel • Production • Création digitale • Événementiel</p>
                <p style="font-size: 1.1rem; color: var(--text-secondary); margin-top: 1rem; font-style: italic;">P Record International – Toujours à la recherche de la perfection</p>
                <div class="hero-buttons">
                    <a href="productions.php" class="btn btn-primary">Découvrir nos Productions</a>
                    <a href="artistes.php" class="btn btn-secondary">Notre Équipe</a>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="about-panel">
                <div class="about-panel__intro">
                    <span class="about-panel__tag">Notre identité</span>
                    <h2 class="section-title about-panel__title">À Propos de P Record</h2>
                    <div class="about-panel__rule" aria-hidden="true"></div>
                </div>
                <div class="about-content">
                    <div class="about-text">
                        <p class="about-text__lead">P Record International est une structure spécialisée dans l'audiovisuel, la production musicale, la création digitale et l'événementiel.</p>
                        <p>Nous accompagnons artistes, entreprises, marques et particuliers dans la création de contenus professionnels, modernes et impactants, en France et à l'international.</p>
                        <div class="about-mission">
                            <span class="about-mission__icon" aria-hidden="true">★</span>
                            <p>Notre mission est de valoriser votre image, raconter votre histoire et vous aider à attirer, convaincre et marquer votre public.</p>
                        </div>
                        <p>P Record International est une équipe créative et polyvalente, passionnée par l'image, le son et la communication visuelle.</p>
                        <p>Nous travaillons avec sérieux, exigence et créativité, de la conception à la réalisation finale.</p>
                        <p>Chaque projet est traité avec une vision unique afin de construire une identité forte, cohérente et professionnelle.</p>
                    </div>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number"><?php echo count(getAllTeamMembers()); ?>+</div>
                            <div class="stat-label">Membres</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo count(getAllProductions()); ?>+</div>
                            <div class="stat-label">Productions</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo count(getUpcomingEvents()); ?>+</div>
                            <div class="stat-label">Événements</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Pays</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="poles-section" id="poles" style="padding: 6rem 0; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 20% 50%, rgba(229, 69, 96, 0.05) 0%, transparent 50%), radial-gradient(circle at 80% 80%, rgba(233, 69, 96, 0.05) 0%, transparent 50%); pointer-events: none;"></div>
        <div class="container" style="position: relative; z-index: 1;">
            <div class="section-header">
                <h2 class="section-title">Nos Services</h2>
                <p class="section-subtitle">Des solutions professionnelles pour tous vos besoins créatifs</p>
            </div>
            <div class="services-grid">
                <!-- Service 1: Audiovisuel -->
                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-video"></i>
                    </div>
                    <h3>Audiovisuel</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Réalisation de clips vidéo</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Tournage vidéo professionnel</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Couverture multicam (streaming)</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Montage vidéo</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Post-production (étalonnage, effets visuels, transitions)</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Prise de son professionnelle</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Vidéos promotionnelles (artistes, entreprises, marques)</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Création de contenus vidéo pour réseaux sociaux</span></li>
                    </ul>
                </div>
                
                <!-- Service 2: Production musicale -->
                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-music"></i>
                    </div>
                    <h3>Production musicale</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Enregistrement studio</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Production instrumentale</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Mixage & mastering</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Accompagnement artistique</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Développement de projets musicaux</span></li>
                    </ul>
                </div>

                <!-- Service 3: Conception de sites internet -->
                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3>Conception de sites internet</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Création de sites web professionnels</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Sites vitrines (artistes, entreprises, événements)</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Design moderne et personnalisé</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Sites responsives (ordinateur, tablette, mobile)</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Maintenance et mises à jour</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Optimisation de la visibilité en ligne</span></li>
                    </ul>
                </div>

                <!-- Service 4: Design & Création visuelle -->
                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3>Design & Création visuelle</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Création d'identité visuelle</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Conception de couvertures :</span></li>
                        <li style="padding-left: 2rem;"><i class="fas fa-circle" style="font-size: 0.4rem;"></i><span>Covers d'albums</span></li>
                        <li style="padding-left: 2rem;"><i class="fas fa-circle" style="font-size: 0.4rem;"></i><span>Covers de singles</span></li>
                        <li style="padding-left: 2rem;"><i class="fas fa-circle" style="font-size: 0.4rem;"></i><span>Covers YouTube</span></li>
                        <li style="padding-left: 2rem;"><i class="fas fa-circle" style="font-size: 0.4rem;"></i><span>Covers réseaux sociaux</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Flyers, affiches, bannières publicitaires</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Branding & image de marque</span></li>
                    </ul>
                </div>

                <!-- Service 5: Événementiel -->
                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-calendar-star"></i>
                    </div>
                    <h3>Événementiel</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Couverture événementielle complète</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Photos et vidéos d'événements</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Aftermovies professionnels</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Captation de concerts et showcases</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Mariages, anniversaires, événements privés et professionnels</span></li>
                    </ul>
                </div>

                <!-- Services complémentaires présentés dans le dossier de presse -->
                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-film"></i>
                    </div>
                    <h3>Production cinématographique</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Accompagnement de projets de création visuelle et cinématographique</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Conception et réalisation de films et formats narratifs</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Suivi de la préparation à la post-production</span></li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                    <h3>Photographie professionnelle</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Prises de vue d'événements et de temps forts</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Portraits professionnels et reportages</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Photographie pour entreprises et institutions</span></li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-volume-high"></i>
                    </div>
                    <h3>Sonorisation & streaming multicaméras</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Solutions sonores adaptées au format de l'événement</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Régie et diffusion en direct avec plusieurs caméras</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Couverture audiovisuelle dynamique pour votre public</span></li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Logistique événementielle</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Appui à la préparation et à la coordination logistique</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Coordination des prestataires et des besoins de production</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Mise en relation selon le projet : artistes, hôtesses, sécurité et traiteurs</span></li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-card-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3>Communication & promotion</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i><span>Création de flyers, affiches et supports de promotion</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Contenus pour renforcer la visibilité de votre projet</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Communication institutionnelle pour présenter vos actions</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-section" id="why-choose" style="padding: 6rem 0; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 50% 20%, rgba(229, 69, 96, 0.08) 0%, transparent 50%), radial-gradient(circle at 80% 80%, rgba(233, 69, 96, 0.08) 0%, transparent 50%); pointer-events: none;"></div>
        <div class="container" style="position: relative; z-index: 1;">
            <div class="section-header">
                <h2 class="section-title">Pourquoi Choisir P Record International</h2>
                <p class="section-subtitle">Des engagements qui font la différence</p>
            </div>
            <div class="why-choose-grid">
                <div class="why-choose-card">
                    <div class="why-choose-icon-wrapper">
                        <i class="fas fa-star why-choose-icon"></i>
                    </div>
                    <h3>Qualité professionnelle</h3>
                </div>
                <div class="why-choose-card">
                    <div class="why-choose-icon-wrapper">
                        <i class="fas fa-lightbulb why-choose-icon"></i>
                    </div>
                    <h3>Créativité et originalité</h3>
                </div>
                <div class="why-choose-card">
                    <div class="why-choose-icon-wrapper">
                        <i class="fas fa-heart why-choose-icon"></i>
                    </div>
                    <h3>Écoute et accompagnement personnalisé</h3>
                </div>
                <div class="why-choose-card">
                    <div class="why-choose-icon-wrapper">
                        <i class="fas fa-clock why-choose-icon"></i>
                    </div>
                    <h3>Respect des délais</h3>
                </div>
                <div class="why-choose-card">
                    <div class="why-choose-icon-wrapper">
                        <i class="fas fa-camera why-choose-icon"></i>
                    </div>
                    <h3>Matériel professionnel</h3>
                </div>
                <div class="why-choose-card">
                    <div class="why-choose-icon-wrapper">
                        <i class="fas fa-globe-americas why-choose-icon"></i>
                    </div>
                    <h3>Vision moderne et internationale</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Clients Section -->
    <section class="clients-section" id="clients" style="padding: 6rem 0;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nos Clients</h2>
                <p class="section-subtitle">Nous accompagnons différents types de clients dans leurs projets</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-top: 3rem;">
                <div style="background: rgba(255, 255, 255, 0.05); padding: 2rem; border-radius: 15px; text-align: center; backdrop-filter: blur(10px); transition: var(--transition);">
                    <div style="font-size: 2.5rem; color: var(--gold-color); margin-bottom: 1rem;">
                        <i class="fas fa-microphone-alt"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 600; color: var(--text-primary);">Artistes et labels</h3>
                </div>
                <div style="background: rgba(255, 255, 255, 0.05); padding: 2rem; border-radius: 15px; text-align: center; backdrop-filter: blur(10px); transition: var(--transition);">
                    <div style="font-size: 2.5rem; color: var(--gold-color); margin-bottom: 1rem;">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 600; color: var(--text-primary);">Entrepreneurs</h3>
                </div>
                <div style="background: rgba(255, 255, 255, 0.05); padding: 2rem; border-radius: 15px; text-align: center; backdrop-filter: blur(10px); transition: var(--transition);">
                    <div style="font-size: 2.5rem; color: var(--gold-color); margin-bottom: 1rem;">
                        <i class="fas fa-tag"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 600; color: var(--text-primary);">Marques</h3>
                </div>
                <div style="background: rgba(255, 255, 255, 0.05); padding: 2rem; border-radius: 15px; text-align: center; backdrop-filter: blur(10px); transition: var(--transition);">
                    <div style="font-size: 2.5rem; color: var(--gold-color); margin-bottom: 1rem;">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 600; color: var(--text-primary);">Associations</h3>
                </div>
                <div style="background: rgba(255, 255, 255, 0.05); padding: 2rem; border-radius: 15px; text-align: center; backdrop-filter: blur(10px); transition: var(--transition);">
                    <div style="font-size: 2.5rem; color: var(--gold-color); margin-bottom: 1rem;">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 600; color: var(--text-primary);">Particuliers</h3>
                </div>
                <div style="background: rgba(255, 255, 255, 0.05); padding: 2rem; border-radius: 15px; text-align: center; backdrop-filter: blur(10px); transition: var(--transition);">
                    <div style="font-size: 2.5rem; color: var(--gold-color); margin-bottom: 1rem;">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 600; color: var(--text-primary);">Organisateurs d'événements</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="partners-section" id="partenaires">
        <div class="container">
            <div class="partners-heading">
                <span class="partners-eyebrow">Ensemble, plus loin</span>
                <h2 class="section-title">Nos partenaires</h2>
                <p class="section-subtitle">Les organisations qui nous accompagnent dans nos projets</p>
            </div>
            <div class="partners-grid">
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/unesco.jpg" alt="" loading="lazy"></div>
                    <figcaption>Ambassade de l'UNESCO Sénégal en France</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/AMBASSADE DU SENEGAL EN FRANCE.jpg" alt="" loading="lazy"></div>
                    <figcaption>Ambassade du Sénégal en France</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo partner-logo--dark"><img src="image/ART BI MANAGEMENT.jpg" alt="" loading="lazy"></div>
                    <figcaption>Art Bi Management <span>Entreprise culturelle</span></figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/AFRIK CONSULT.jpg" alt="" loading="lazy"></div>
                    <figcaption>Afrik'Consult</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/ALBOURAKH.jpg" alt="" loading="lazy"></div>
                    <figcaption>Albourakh TV Events</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/ALLIANCE.jpg" alt="" loading="lazy"></div>
                    <figcaption>Alliance Paris-Dakar International</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/BLUID AFRICA.jpg" alt="" loading="lazy"></div>
                    <figcaption>Build Africa</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/FIGAS.jpg" alt="" loading="lazy"></div>
                    <figcaption>FIGAS</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/FITDS.jpg" alt="" loading="lazy"></div>
                    <figcaption>FITDS</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/GROUPE TAQUET.jpg" alt="" loading="lazy"></div>
                    <figcaption>Groupe Taquet</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/LE FALLILOU.jpg" alt="" loading="lazy"></div>
                    <figcaption>Le Falilou Traiteur</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/MHG.jpg" alt="" loading="lazy"></div>
                    <figcaption>Marie Hair Genève</figcaption>
                </figure>
                <figure class="partner-card">
                    <div class="partner-logo"><img src="image/PATAKA.jpg" alt="" loading="lazy"></div>
                    <figcaption>Pataka</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- Featured Artists Section -->
    <section class="artists-section" id="artists">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Notre Équipe</h2>
                <p class="section-subtitle">Rencontrez les talents qui font de P Record International un label d'exception</p>
                <a href="artistes.php" class="view-all-link">Voir toute l'équipe <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="artists-grid">
                <?php if (!empty($featuredTeam)): ?>
                    <?php foreach ($featuredTeam as $member): ?>
                        <div class="artist-card">
                            <div class="artist-image">
                                <?php if ($member['image']): ?>
                                    <?php $teamImage = str_starts_with($member['image'], 'image/') ? $member['image'] : 'uploads/' . $member['image']; ?>
                                    <img src="<?php echo htmlspecialchars($teamImage); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>"<?php if ($member['name'] === 'Papi Medoune Ndiaye') echo ' class="pdg-portrait"'; ?>>
                                <?php else: ?>
                                    <div class="artist-placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="artist-info">
                                <h3 class="artist-name"><?php echo htmlspecialchars($member['name']); ?></h3>
                                <?php if ($member['role']): ?>
                                    <p class="artist-genre" style="color: var(--gold-color); font-weight: 600;"><?php echo htmlspecialchars($member['role']); ?></p>
                                <?php endif; ?>
                                <?php if ($member['bio']): ?>
                                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">
                                        <?php echo htmlspecialchars(substr($member['bio'], 0, 80)) . (strlen($member['bio']) > 80 ? '...' : ''); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <p>L'équipe sera bientôt présentée ici</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Productions Section -->
    <section class="productions-section" id="productions">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nos Productions</h2>
                <p class="section-subtitle">Dernières sorties et prochaines releases</p>
                <a href="productions.php" class="view-all-link">Voir toutes les productions <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="productions-grid">
                <?php if (!empty($recentProductions)): ?>
                    <?php foreach ($recentProductions as $production): ?>
                        <div class="production-card">
                            <div class="production-image">
                                <?php if ($production['cover_image']): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($production['cover_image']); ?>" alt="<?php echo htmlspecialchars($production['title']); ?>">
                                <?php else: ?>
                                    <div class="production-placeholder">
                                        <i class="fas fa-compact-disc"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="production-badge">
                                    <?php 
                                    $statusLabels = ['upcoming' => 'À venir', 'released' => 'Sorti', 'archived' => 'Archivé'];
                                    echo $statusLabels[$production['status']] ?? $production['status'];
                                    ?>
                                </div>
                            </div>
                            <div class="production-info">
                                <h3 class="production-title"><?php echo htmlspecialchars($production['title']); ?></h3>
                                <?php if ($production['release_date']): ?>
                                    <p class="production-date">
                                        <i class="far fa-calendar"></i>
                                        <?php echo date('d/m/Y', strtotime($production['release_date'])); ?>
                                    </p>
                                <?php endif; ?>
                                <?php if ($production['genre']): ?>
                                    <p class="production-genre"><?php echo htmlspecialchars($production['genre']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-compact-disc"></i>
                        <p>Aucune production pour le moment</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="events-section" id="events">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Événements à Venir</h2>
                <p class="section-subtitle">Rejoignez-nous lors de nos prochains événements</p>
                <a href="evenements.php" class="view-all-link">Voir tous les événements <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="events-grid">
                <?php if (!empty($upcomingEvents)): ?>
                    <?php foreach ($upcomingEvents as $event): ?>
                        <div class="event-card">
                            <div class="event-image">
                                <?php if ($event['image']): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($event['image']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                                <?php else: ?>
                                    <div class="event-placeholder">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="event-content">
                                <div class="event-date">
                                    <span class="event-day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                                    <span class="event-month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                                </div>
                                <div class="event-details">
                                    <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                                    <?php if ($event['location']): ?>
                                        <p class="event-location">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?php echo htmlspecialchars($event['location']); ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if ($event['description']): ?>
                                        <p class="event-description"><?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar-alt"></i>
                        <p>Aucun événement à venir pour le moment</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Distinctions & Récompenses -->
    <section class="distinctions-section" id="distinctions">
        <div class="container">
            <div class="section-header distinctions-header">
                <span class="distinctions-tag">Excellence & reconnaissance</span>
                <h2 class="section-title">Nos Distinctions & Récompenses</h2>
                <p class="section-subtitle">Trois reconnaissances qui témoignent de notre savoir-faire</p>
            </div>

            <div class="distinctions-grid">
                <article class="distinction-card">
                    <div class="distinction-visual">
                        <img src="image/trophee_2025_meilleur_realisateur.png" alt="Trophée 2025 - Meilleur Réalisateur de la Diaspora">
                    </div>
                    <div class="distinction-content">
                        <span class="distinction-year">2025</span>
                        <h3>Meilleur Réalisateur<br>de la Diaspora</h3>
                    </div>
                </article>

                <article class="distinction-card">
                    <div class="distinction-visual">
                        <img src="image/trophee_2026_prix_leader.png" alt="Trophée 2026 - Prix Leader Production Events">
                    </div>
                    <div class="distinction-content">
                        <span class="distinction-year">2026</span>
                        <h3>Prix Leader<br>Production Events</h3>
                    </div>
                </article>

                <article class="distinction-card">
                    <div class="distinction-visual">
                        <img src="image/trophee_2025_zozo_events.png" alt="Trophée 2025 - Zozo Events 3e édition">
                    </div>
                    <div class="distinction-content">
                        <span class="distinction-year">2025</span>
                        <h3>Zozo Events<br>3e Édition</h3>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Nos Réalisations -->
    <section class="realisations-section" id="realisations">
        <div class="container">
            <div class="section-header realisations-header">
                <span class="realisations-tag">Références & expériences</span>
                <h2 class="section-title">Nos Réalisations</h2>
                <p class="section-subtitle">Des projets créatifs menés auprès d'institutions, d'entreprises, d'artistes et d'événements internationaux</p>
            </div>

            <div class="realisations-grid">
                <article class="realisation-card">
                    <span class="realisation-number">01</span>
                    <div class="realisation-icon"><i class="fas fa-landmark"></i></div>
                    <h3>Ambassade du Sénégal</h3>
                    <p>France</p>
                </article>

                <article class="realisation-card">
                    <span class="realisation-number">02</span>
                    <div class="realisation-icon"><i class="fas fa-building"></i></div>
                    <h3>Groupe Alpha ISI</h3>
                    <p>France · Sénégal · Côte d'Ivoire</p>
                </article>

                <article class="realisation-card">
                    <span class="realisation-number">03</span>
                    <div class="realisation-icon"><i class="fas fa-calendar-days"></i></div>
                    <h3>Salon annuel MeetSénégal</h3>
                    <p>Paris · Toulouse</p>
                </article>

                <article class="realisation-card">
                    <span class="realisation-number">04</span>
                    <div class="realisation-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>1re édition du Forum PRICE 2026</h3>
                    <p>Paris · Promotion des Investissements et de la Compétitivité Économique</p>
                </article>

                <article class="realisation-card">
                    <span class="realisation-number">05</span>
                    <div class="realisation-icon"><i class="fas fa-music"></i></div>
                    <h3>Festival international de Blois — FIGAS</h3>
                    <p>Production & couverture audiovisuelle</p>
                </article>

                <article class="realisation-card">
                    <span class="realisation-number">06</span>
                    <div class="realisation-icon"><i class="fas fa-screwdriver-wrench"></i></div>
                    <h3>Groupe Menuiserie Taquet Cloisons</h3>
                    <p>France</p>
                </article>

                <article class="realisation-card">
                    <span class="realisation-number">07</span>
                    <div class="realisation-icon"><i class="fas fa-microphone-lines"></i></div>
                    <h3>Concert de Wally Seck</h3>
                    <p>Adidas Arena de Paris</p>
                </article>

                <article class="realisation-card">
                    <span class="realisation-number">08</span>
                    <div class="realisation-icon"><i class="fas fa-microphone-lines"></i></div>
                    <h3>Concert de Sidy Diop</h3>
                    <p>Zénith de Paris</p>
                </article>

                <article class="realisation-card">
                    <span class="realisation-number">09</span>
                    <div class="realisation-icon"><i class="fas fa-globe-europe"></i></div>
                    <h3>Festival international « Over the Border »</h3>
                    <p>Allemagne</p>
                </article>

                <article class="realisation-card">
                    <span class="realisation-number">10</span>
                    <div class="realisation-icon"><i class="fas fa-earth-africa"></i></div>
                    <h3>Dellu Saraba</h3>
                    <p>Culture Sénégalaise dans le monde · Sénégal · Paris · New York</p>
                </article>
            </div>

            <p class="realisations-note"><i class="fas fa-circle-info"></i> Les détails de mission, dates et crédits précis restent à confirmer avant diffusion officielle.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="image/logo.png" alt="P Record Logo" onerror="this.hidden=true">
                        <span>P Record International</span>
                    </div>
                    <p class="footer-description">Structure spécialisée dans l'audiovisuel, la production musicale, la création digitale et l'événementiel.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/p_record_international_/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.tiktok.com/@p.record.international" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                        <a href="https://wa.me/33758935554" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://youtube.com/@precordinternationaltv?si=5MIJLF6a4N13RNnW" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="#" aria-label="Spotify"><i class="fab fa-spotify"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3 class="footer-title">Navigation</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="artistes.php">Notre Équipe</a></li>
                        <li><a href="productions.php">Productions</a></li>
                        <li><a href="evenements.php">Événements</a></li>
                        <li><a href="rendez-vous.php">Rendez-vous</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3 class="footer-title">Informations</h3>
                    <ul class="footer-links">
                        <li><a href="contact.php">Nous Contacter</a></li>
                        <li><a href="#">À Propos</a></li>
                        <li><a href="#">Politique de Confidentialité</a></li>
                        <li><a href="#">Mentions Légales</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3 class="footer-title">Contact</h3>
                    <ul class="footer-contact">
                        <li><i class="fas fa-envelope"></i> <a href="mailto:papi@precordinternational.com">papi@precordinternational.com</a></li>
                        <li><i class="fab fa-whatsapp"></i> <a href="https://wa.me/33758935554">WhatsApp : +33 7 58 93 55 54</a></li>
                        <li><i class="fas fa-map-marker-alt"></i> Paris, France</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> P Record International. Tous droits réservés.</p>
                <p style="margin-top: 0.5rem; font-size: 0.9rem;">Site créé par <a href="#" style="color: var(--gold-color); text-decoration: none; font-weight: 600;">S2NTech</a></p>
            </div>
        </div>
    </footer>
    </div><!-- /.home-page__content -->

    <?php include 'includes/chatbot.php'; ?>
    <script src="js/main.js?v=slider3"></script>
</body>
</html>

