<?php
require_once 'config.php';
require_once 'includes/functions.php';

$message = '';
$messageType = '';
$handoff = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['prepared'], $_SESSION['contact_handoff'])) {
    $handoff = $_SESSION['contact_handoff'];
    unset($_SESSION['contact_handoff']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $messageText = sanitize($_POST['message'] ?? '');
    $channel = $_POST['channel'] ?? '';

    if (!empty($name) && !empty($email) && !empty($messageText)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if (!in_array($channel, ['email', 'whatsapp'], true)) {
                $message = 'Veuillez choisir un moyen de contact.';
                $messageType = 'error';
            } elseif (insertContact($name, $email, $subject, $messageText)) {
                $_SESSION['contact_handoff'] = [
                    'channel' => $channel,
                    'url' => buildContactHandoffUrl($channel, $subject ?: 'Demande de contact - P Record International', [
                        'Nom : ' . $name,
                        'E-mail : ' . $email,
                        '',
                        $messageText,
                    ]),
                ];
                header('Location: contact.php?prepared=1', true, 303);
                exit;
            } else {
                $message = 'Une erreur est survenue. Veuillez réessayer.';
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
    <title>Contact - P Record International</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <style>
        .contact-section {
            padding: 6rem 0;
            background: var(--secondary-color);
        }
        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: start;
        }
        .contact-info {
            background: rgba(255, 255, 255, 0.05);
            padding: 3rem;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }
        .contact-info h2 {
            font-size: 2rem;
            margin-bottom: 2rem;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .contact-item {
            display: flex;
            align-items: start;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .contact-item i {
            font-size: 1.5rem;
            color: var(--gold-color);
            margin-top: 0.25rem;
        }
        .contact-item-content h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }
        .contact-item-content p {
            color: var(--text-secondary);
        }
        .contact-item-content {
            min-width: 0;
            overflow-wrap: anywhere;
        }
        .contact-item-content a {
            color: inherit;
        }
        .contact-item-content a:hover {
            color: var(--gold-color);
        }
        .contact-form {
            background: rgba(255, 255, 255, 0.05);
            padding: 3rem;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-weight: 600;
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
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--gold-color);
            background: rgba(255, 255, 255, 0.15);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }
        .form-group input.error,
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
        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: minmax(0, 1fr);
                gap: 2rem;
            }
            .contact-info,
            .contact-form {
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
                    <li><a href="rendez-vous.php">Rendez-vous</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header" style="margin-top: 70px; padding: 4rem 0; background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
        <div class="container">
            <h1 class="section-title" style="text-align: center; margin-bottom: 1rem;">Contactez-nous</h1>
            <p class="section-subtitle">Nous serions ravis d'entendre votre avis</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-container">
                <div class="contact-info">
                    <h2>Informations de Contact</h2>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div class="contact-item-content">
                            <h3>Email</h3>
                            <p><a href="mailto:papi@precordinternational.com">papi@precordinternational.com</a></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fab fa-whatsapp"></i>
                        <div class="contact-item-content">
                            <h3>WhatsApp</h3>
                            <p><a href="https://wa.me/33758935554">+33 7 58 93 55 54</a></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div class="contact-item-content">
                            <h3>Adresse</h3>
                            <p>Paris, France</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div class="contact-item-content">
                            <h3>Horaires</h3>
                            <p>Lun - Ven: 9h00 - 18h00<br>Sam: 10h00 - 16h00</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <h2 style="font-size: 2rem; margin-bottom: 2rem; background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Envoyez-nous un message</h2>
                    
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $messageType; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($handoff): ?>
                        <div class="alert alert-success" role="status">
                            Votre demande est enregistrée. Elle n'est pas encore envoyée : terminez l'envoi dans votre application.
                            <p><a class="handoff-link" data-contact-handoff href="<?php echo htmlspecialchars($handoff['url'], ENT_QUOTES, 'UTF-8'); ?>">Ouvrir <?php echo $handoff['channel'] === 'email' ? 'mon e-mail' : 'WhatsApp'; ?></a></p>
                        </div>
                    <?php endif; ?>

                    <form id="contactForm" method="POST" action="">
                        <div class="form-group">
                            <label for="name">Nom complet *</label>
                            <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="subject">Sujet</label>
                            <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        <fieldset class="contact-channel">
                            <legend>Envoyer avec *</legend>
                            <label><input type="radio" name="channel" value="email" required <?php echo ($_POST['channel'] ?? '') === 'email' ? 'checked' : ''; ?>> E-mail</label>
                            <label><input type="radio" name="channel" value="whatsapp" required <?php echo ($_POST['channel'] ?? '') === 'whatsapp' ? 'checked' : ''; ?>> WhatsApp</label>
                        </fieldset>
                        <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                            <i class="fas fa-paper-plane"></i> Préparer le message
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
                    <p class="footer-description">Label de production musicale international dédié à l'excellence artistique.</p>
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
            </div>
        </div>
    </footer>

    <?php include 'includes/chatbot.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>

