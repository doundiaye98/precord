<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$currentPage = 'index';
$baseUrl = rtrim(SITE_URL, '/');
$adminUrl = $baseUrl . '/admin';
$pageTitle = 'Tableau de bord';
require_once __DIR__ . '/header.php';
?>
<div class="admin-page-header">
    <h1><i class="fas fa-tachometer-alt"></i> Tableau de bord</h1>
</div>

<div class="dashboard-grid">
    <a href="team.php" class="admin-dash-card">
        <div class="card-icon"><i class="fas fa-users"></i></div>
        <p class="card-value"><?php echo count(getAllTeamMembers()); ?></p>
        <p class="card-label">Équipe · Gérer</p>
    </a>
    <a href="productions.php" class="admin-dash-card">
        <div class="card-icon"><i class="fas fa-compact-disc"></i></div>
        <p class="card-value"><?php echo count(getAllProductions()); ?></p>
        <p class="card-label">Productions · Gérer</p>
    </a>
    <a href="events.php" class="admin-dash-card">
        <div class="card-icon"><i class="fas fa-calendar-alt"></i></div>
        <p class="card-value"><?php echo count(getAllEvents()); ?></p>
        <p class="card-label">Événements · Gérer</p>
    </a>
    <a href="appointments.php" class="admin-dash-card">
        <div class="card-icon"><i class="fas fa-calendar-check"></i></div>
        <p class="card-value"><?php echo count(getAllAppointments()); ?></p>
        <p class="card-label">Rendez-vous · Voir</p>
    </a>
    <a href="contacts.php" class="admin-dash-card">
        <div class="card-icon"><i class="fas fa-envelope"></i></div>
        <p class="card-value"><?php echo count(getAllContacts()); ?></p>
        <p class="card-label">Messages contact · Voir</p>
    </a>
    <a href="artists.php" class="admin-dash-card">
        <div class="card-icon"><i class="fas fa-microphone-alt"></i></div>
        <p class="card-value"><?php echo count(getAllArtists()); ?></p>
        <p class="card-label">Artistes · Gérer</p>
    </a>
</div>

<p style="margin-top: 2rem; color: var(--admin-text-muted); font-size: 0.9rem;">
    Accès admin : aucun lien sur la page d'accueil. Connexion : <strong><?php echo htmlspecialchars($adminUrl); ?>/login.php</strong><br>
    Identifiants par défaut : <strong>admin</strong> / <strong>admin123</strong>
</p>
<?php require_once __DIR__ . '/footer.php'; ?>
