<?php
require_once 'config.php';
require_once 'includes/functions.php';

$productions = getAllProductions();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productions - P Record International</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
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
                    <li><a href="productions.php" class="active">Productions</a></li>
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
            <h1 class="section-title" style="text-align: center; margin-bottom: 1rem;">Nos Productions</h1>
            <p class="section-subtitle">Découvrez toutes nos réalisations musicales</p>
        </div>
    </section>

    <!-- Productions Grid -->
    <section class="productions-section">
        <div class="container">
            <div class="productions-grid">
                <?php if (!empty($productions)): ?>
                    <?php foreach ($productions as $production): ?>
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
                                <?php if ($production['artist_name']): ?>
                                    <p style="color: var(--gold-color); font-size: 0.95rem; margin-bottom: 0.5rem;">
                                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($production['artist_name']); ?>
                                    </p>
                                <?php endif; ?>
                                <?php if ($production['release_date']): ?>
                                    <p class="production-date">
                                        <i class="far fa-calendar"></i>
                                        <?php echo date('d/m/Y', strtotime($production['release_date'])); ?>
                                    </p>
                                <?php endif; ?>
                                <?php if ($production['genre']): ?>
                                    <p class="production-genre"><?php echo htmlspecialchars($production['genre']); ?></p>
                                <?php endif; ?>
                                <?php if ($production['description']): ?>
                                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.75rem;">
                                        <?php echo htmlspecialchars(substr($production['description'], 0, 100)) . (strlen($production['description']) > 100 ? '...' : ''); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-compact-disc"></i>
                        <p>Aucune production pour le moment</p>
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

