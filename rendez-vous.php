<?php
require_once 'config.php';
require_once 'includes/functions.php';

$message = '';
$messageType = '';
$handoff = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['prepared'], $_SESSION['booking_handoff'])) {
    $handoff = $_SESSION['booking_handoff'];
    unset($_SESSION['booking_handoff']);
}

// Types de services disponibles
$serviceTypes = [
    // Audiovisuel
    'realisation_clips' => '🎬 Réalisation de clips vidéo',
    'tournage_video' => '🎬 Tournage vidéo professionnel',
    'couverture_multicam' => '🎬 Couverture multicam (streaming)',
    'montage_video' => '🎬 Montage vidéo',
    'post_production' => '🎬 Post-production (étalonnage, effets visuels, transitions)',
    'prise_son' => '🎬 Prise de son professionnelle',
    'videos_promotionnelles' => '🎬 Vidéos promotionnelles (artistes, entreprises, marques)',
    'contenus_video_reseaux' => '🎬 Création de contenus vidéo pour réseaux sociaux',
    'production_cinematographique' => '🎬 Production cinématographique et films',
    'streaming_multicameras' => '🎥 Streaming multicaméras et diffusion en direct',
    
    // Production musicale
    'enregistrement_studio' => '🎵 Enregistrement studio',
    'production_instrumentale' => '🎵 Production instrumentale',
    'mixage_mastering' => '🎵 Mixage & mastering',
    'accompagnement_artiste' => '🎵 Accompagnement artistique',
    'developpement_projets' => '🎵 Développement de projets musicaux',
    
    // Conception de sites internet
    'creation_sites_web' => '🌐 Création de sites web professionnels',
    'sites_vitrines' => '🌐 Sites vitrines (artistes, entreprises, événements)',
    'design_personnalise' => '🌐 Design moderne et personnalisé',
    'sites_responsives' => '🌐 Sites responsives (ordinateur, tablette, mobile)',
    'maintenance_sites' => '🌐 Maintenance et mises à jour',
    'optimisation_visibilite' => '🌐 Optimisation de la visibilité en ligne',
    
    // Design & Création visuelle
    'identite_visuelle' => '🎨 Création d\'identité visuelle',
    'covers_albums' => '🎨 Covers d\'albums',
    'covers_singles' => '🎨 Covers de singles',
    'covers_youtube' => '🎨 Covers YouTube',
    'covers_reseaux' => '🎨 Covers réseaux sociaux',
    'flyers_affiches' => '🎨 Flyers, affiches, bannières publicitaires',
    'branding' => '🎨 Branding & image de marque',
    'communication_promotion' => '📣 Communication, promotion et supports imprimés',
    'communication_institutionnelle' => '📣 Communication institutionnelle',
    
    // Événementiel
    'couverture_evenementielle' => '🎉 Couverture événementielle complète',
    'photos_videos_evenements' => '🎉 Photos et vidéos d\'événements',
    'photographie_professionnelle' => '📷 Photographie professionnelle, portraits et reportages',
    'sonorisation_evenementielle' => '🔊 Sonorisation et régie technique événementielle',
    'logistique_evenementielle' => '🎉 Logistique et coordination événementielle',
    'prestataires_evenementiels' => '🤝 Mise en relation avec des prestataires événementiels',
    'aftermovies' => '🎉 Aftermovies professionnels',
    'captation_concerts' => '🎉 Captation de concerts et showcases',
    'evenements_prives' => '🎉 Mariages, anniversaires, événements privés et professionnels',
    
    // Autre
    'autre' => 'Autre'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $serviceType = sanitize($_POST['service_type'] ?? '');
    $budget = sanitize($_POST['budget'] ?? '');
    $eventDate = sanitize($_POST['event_date'] ?? '');
    $eventTime = sanitize($_POST['event_time'] ?? '');
    $location = sanitize($_POST['location'] ?? '');
    $messageText = sanitize($_POST['message'] ?? '');
    $channel = $_POST['channel'] ?? '';

    // Validation
    if (!empty($name) && !empty($email) && !empty($serviceType)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if (in_array($serviceType, array_keys($serviceTypes))) {
                if (!in_array($channel, ['email', 'whatsapp'], true)) {
                    $message = 'Veuillez choisir un moyen de contact.';
                    $messageType = 'error';
                } elseif (insertAppointment($name, $email, $phone, $serviceType, $budget, $eventDate, $eventTime, $location, $messageText)) {
                    $_SESSION['booking_handoff'] = [
                        'channel' => $channel,
                        'url' => buildContactHandoffUrl($channel, 'Demande de service - P Record International', [
                            'Nom : ' . $name,
                            'E-mail : ' . $email,
                            'Téléphone : ' . $phone,
                            'Service : ' . $serviceTypes[$serviceType],
                            'Budget : ' . $budget,
                            'Date : ' . $eventDate,
                            'Heure : ' . $eventTime,
                            'Lieu : ' . $location,
                            '',
                            'Détails : ' . $messageText,
                        ]),
                    ];
                    header('Location: rendez-vous.php?prepared=1', true, 303);
                    exit;
                } else {
                    $message = 'Une erreur est survenue. Veuillez réessayer.';
                    $messageType = 'error';
                }
            } else {
                $message = 'Type de service invalide.';
                $messageType = 'error';
            }
        } else {
            $message = 'Veuillez entrer une adresse email valide.';
            $messageType = 'error';
        }
    } else {
        $message = 'Veuillez remplir tous les champs requis.';
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rendez-vous - P Record International</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <style>
        .booking-section {
            padding: 6rem 0;
            background: var(--secondary-color);
            margin-top: 70px;
        }
        .booking-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .booking-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        .booking-header h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            margin-bottom: 1rem;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .booking-header p {
            font-size: 1.2rem;
            color: var(--text-secondary);
        }
        .booking-form {
            background: rgba(255, 255, 255, 0.05);
            padding: 3rem;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 0.95rem;
        }
        .form-group label .required {
            color: var(--gold-color);
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 1rem;
            font-family: inherit;
            transition: var(--transition);
        }
        .form-group select {
            width: 100%;
            padding: 1rem;
            background: rgba(15, 52, 96, 0.6);
            border: 2px solid rgba(233, 69, 96, 0.5);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 1rem;
            font-family: inherit;
            transition: var(--transition);
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--gold-color);
            background: rgba(255, 255, 255, 0.15);
        }
        .form-group select:focus {
            outline: none;
            border-color: var(--gold-color);
            background: rgba(15, 52, 96, 0.8);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .form-group input.error,
        .form-group select.error,
        .form-group textarea.error {
            border-color: #e94560;
        }
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .alert-success {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid rgba(76, 175, 80, 0.5);
            color: #81c784;
        }
        .alert-error {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.5);
            color: #ef5350;
        }
        .service-info {
            background: rgba(255, 255, 255, 0.08);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid var(--gold-color);
            backdrop-filter: blur(10px);
        }
        .service-info h3 {
            color: var(--gold-color);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
            font-weight: 700;
        }
        .service-info p {
            color: var(--text-primary);
            font-size: 0.95rem;
            line-height: 1.8;
            opacity: 0.95;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .booking-form {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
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
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="artistes.php">Notre Équipe</a></li>
                    <li><a href="productions.php">Productions</a></li>
                    <li><a href="evenements.php">Événements</a></li>
                    <li><a href="rendez-vous.php" class="active">Rendez-vous</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Booking Section -->
    <section class="booking-section">
        <div class="container">
            <div class="booking-container">
                <div class="booking-header">
                    <h1>Prenez Rendez-vous</h1>
                    <p>Réservez votre session photo, événement ou production</p>
                </div>

                <div class="service-info">
                    <h3><i class="fas fa-info-circle"></i> Nos Services</h3>
                    <p>P Record International est une structure spécialisée dans l'audiovisuel, la production musicale, la création digitale et l'événementiel. Nous proposons une gamme complète de services professionnels : <strong>Audiovisuel</strong> (réalisation de clips, tournage, montage, post-production), <strong>Production musicale</strong> (enregistrement studio, mixage, mastering), <strong>Conception de sites internet</strong> (création, design, maintenance), <strong>Design & Création visuelle</strong> (identité visuelle, covers, branding), et <strong>Événementiel</strong> (couverture complète, aftermovies, captation). Remplissez le formulaire puis terminez l'envoi par e-mail ou WhatsApp. Le rendez-vous devra être confirmé par notre équipe.</p>
                </div>

                <div class="booking-form">
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $messageType; ?>">
                            <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($handoff): ?>
                        <div class="alert alert-success" role="status">
                            Votre demande est enregistrée. Elle n'est pas encore envoyée : terminez l'envoi dans votre application.
                            <p><a class="handoff-link" data-contact-handoff href="<?php echo htmlspecialchars($handoff['url'], ENT_QUOTES, 'UTF-8'); ?>">Ouvrir <?php echo $handoff['channel'] === 'email' ? 'mon e-mail' : 'WhatsApp'; ?></a></p>
                        </div>
                    <?php endif; ?>

                    <form id="bookingForm" method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nom complet <span class="required">*</span></label>
                                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email <span class="required">*</span></label>
                                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Téléphone</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="service_type">Type de service <span class="required">*</span></label>
                                <select id="service_type" name="service_type" required>
                                    <option value="">Sélectionnez un service</option>
                                    <?php foreach ($serviceTypes as $key => $label): ?>
                                        <option value="<?php echo $key; ?>" <?php echo (isset($_POST['service_type']) && $_POST['service_type'] === $key) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="budget">Budget (optionnel)</label>
                                <input type="text" id="budget" name="budget" placeholder="Ex: 500€, 1000-2000€, etc." value="<?php echo htmlspecialchars($_POST['budget'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="event_date">Date souhaitée</label>
                                <input type="date" id="event_date" name="event_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($_POST['event_date'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="event_time">Heure souhaitée</label>
                                <input type="time" id="event_time" name="event_time" value="<?php echo htmlspecialchars($_POST['event_time'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <!-- Espace vide pour équilibrer la grille -->
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label for="location">Lieu de l'événement</label>
                            <input type="text" id="location" name="location" placeholder="Adresse ou lieu de l'événement" value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                        </div>

                        <div class="form-group full-width">
                            <label for="message">Message / Détails supplémentaires</label>
                            <textarea id="message" name="message" placeholder="Décrivez votre projet, vos besoins spécifiques, le nombre de participants, etc."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>

                        <fieldset class="contact-channel">
                            <legend>Envoyer avec <span class="required">*</span></legend>
                            <label><input type="radio" name="channel" value="email" required <?php echo ($_POST['channel'] ?? '') === 'email' ? 'checked' : ''; ?>> E-mail</label>
                            <label><input type="radio" name="channel" value="whatsapp" required <?php echo ($_POST['channel'] ?? '') === 'whatsapp' ? 'checked' : ''; ?>> WhatsApp</label>
                        </fieldset>
                        <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                            <i class="fas fa-calendar-check"></i> Préparer la demande
                        </button>
                    </form>
                </div>
            </div>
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

    <?php include 'includes/chatbot.php'; ?>
    <script src="js/main.js"></script>
    <script>
        // Validation du formulaire
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const serviceType = document.getElementById('service_type');
            let isValid = true;

            // Remove previous error classes
            [name, email, serviceType].forEach(field => {
                if (field) {
                    field.classList.remove('error');
                }
            });

            // Validate name
            if (name.value.trim().length < 2) {
                name.classList.add('error');
                isValid = false;
            }

            // Validate email
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                email.classList.add('error');
                isValid = false;
            }

            // Validate service type
            if (!serviceType.value) {
                serviceType.classList.add('error');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs requis correctement.');
            }
        });
    </script>
</body>
</html>

