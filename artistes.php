<?php
require_once 'config.php';
require_once 'includes/functions.php';

$teamMembers = getAllTeamMembers();
if (empty($teamMembers)) {
    $teamMembers = [[
        'name' => 'Papi Medoune Ndiaye',
        'role' => 'PDG & Réalisateur Audiovisuel',
        'bio' => "Réalisateur, caméraman et photographe professionnel spécialisé dans les films institutionnels, les documentaires, ainsi que la couverture vidéo et photo d’événements.\n\nP-J Events — Indépendant : décembre 2020 à aujourd’hui.\nP Record International — PDG : février 2023 à aujourd’hui.\nArt bi management — Chef d’équipe : février 2006 à octobre 2018.",
        'image' => 'image/WhatsApp Image 2026-12-13 at 15.19.55 (4).jpeg',
        'email' => null,
        'phone' => null,
        'social_facebook' => null,
        'social_twitter' => null,
        'social_instagram' => null,
        'social_linkedin' => null,
    ]];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notre Équipe - P Record International</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <style>
        .team-section {
            padding: 6rem 0;
            background: var(--secondary-color);
        }
        .team-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        .team-header h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            margin-bottom: 1rem;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .team-header p {
            font-size: 1.2rem;
            color: var(--text-secondary);
            max-width: 700px;
            margin: 0 auto;
        }
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2.5rem;
        }
        .team-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            overflow: hidden;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            text-align: center;
        }
        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            background: rgba(255, 255, 255, 0.08);
        }
        .team-image {
            position: relative;
            width: 100%;
            padding-top: 100%;
            overflow: hidden;
            background: var(--gradient-3);
        }
        .team-image img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        .team-card:hover .team-image img {
            transform: scale(1.1);
        }
        .team-placeholder {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: rgba(255, 255, 255, 0.5);
        }
        .team-info {
            padding: 2rem 1.5rem;
        }
        .team-name {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-family: 'Montserrat', sans-serif;
        }
        .team-role {
            color: var(--gold-color);
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .team-bio {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            min-height: 60px;
            white-space: pre-line;
        }
        .team-social {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }
        .team-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: var(--text-primary);
            text-decoration: none;
            transition: var(--transition);
        }
        .team-social a:hover {
            background: var(--gradient-2);
            transform: translateY(-3px);
        }
        .team-contact {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .team-contact-item {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin: 0.5rem 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .team-contact-item i {
            color: var(--gold-color);
        }
        @media (max-width: 768px) {
            .team-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 2rem;
            }
        }
        @media (max-width: 480px) {
            .team-grid {
                grid-template-columns: 1fr;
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
                    <li><a href="artistes.php" class="active">Notre Équipe</a></li>
                    <li><a href="productions.php">Productions</a></li>
                    <li><a href="evenements.php">Événements</a></li>
                    <li><a href="rendez-vous.php">Rendez-vous</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header" style="margin-top: 70px; padding: 4rem 0; background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
        <div class="container">
            <h1 class="section-title" style="text-align: center; margin-bottom: 1rem;">Notre Équipe</h1>
            <p class="section-subtitle">Rencontrez les talents qui font de P Record International un label d'exception</p>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="team-grid">
                <?php if (!empty($teamMembers)): ?>
                    <?php foreach ($teamMembers as $member): ?>
                        <div class="team-card">
                            <div class="team-image">
                                <?php if ($member['image']): ?>
                                    <?php $teamImage = str_starts_with($member['image'], 'image/') ? $member['image'] : 'uploads/' . $member['image']; ?>
                                    <img src="<?php echo htmlspecialchars($teamImage); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>"<?php if ($member['name'] === 'Papi Medoune Ndiaye') echo ' class="pdg-portrait"'; ?>>
                                <?php else: ?>
                                    <div class="team-placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="team-info">
                                <h3 class="team-name"><?php echo htmlspecialchars($member['name']); ?></h3>
                                <p class="team-role"><?php echo htmlspecialchars($member['role']); ?></p>
                                <?php if ($member['bio']): ?>
                                    <p class="team-bio"><?php echo htmlspecialchars($member['bio']); ?></p>
                                <?php endif; ?>
                                
                                <?php if ($member['email'] || $member['phone']): ?>
                                    <div class="team-contact">
                                        <?php if ($member['email']): ?>
                                            <div class="team-contact-item">
                                                <i class="fas fa-envelope"></i>
                                                <span><?php echo htmlspecialchars($member['email']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($member['phone']): ?>
                                            <div class="team-contact-item">
                                                <i class="fas fa-phone"></i>
                                                <span><?php echo htmlspecialchars($member['phone']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($member['social_facebook'] || $member['social_twitter'] || $member['social_instagram'] || $member['social_linkedin']): ?>
                                    <div class="team-social">
                                        <?php if ($member['social_facebook']): ?>
                                            <a href="<?php echo htmlspecialchars($member['social_facebook']); ?>" target="_blank" aria-label="Facebook">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($member['social_twitter']): ?>
                                            <a href="<?php echo htmlspecialchars($member['social_twitter']); ?>" target="_blank" aria-label="Twitter">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($member['social_instagram']): ?>
                                            <a href="<?php echo htmlspecialchars($member['social_instagram']); ?>" target="_blank" aria-label="Instagram">
                                                <i class="fab fa-instagram"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($member['social_linkedin']): ?>
                                            <a href="<?php echo htmlspecialchars($member['social_linkedin']); ?>" target="_blank" aria-label="LinkedIn">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <i class="fas fa-users"></i>
                        <p>Aucun membre de l'équipe pour le moment</p>
                        <p style="margin-top: 1rem; color: var(--text-muted);">L'équipe sera bientôt présentée ici.</p>
                        <a href="index.php" class="btn btn-primary" style="margin-top: 1.5rem;">Retour à l'accueil</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="js/main.js"></script>
</body>
</html>
