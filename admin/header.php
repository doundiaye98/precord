<?php
if (!defined('ADMIN_HEADER')) {
    define('ADMIN_HEADER', true);
    $adminBaseUrl = rtrim(SITE_URL, '/') . '/admin';
    $siteBaseUrl = rtrim(SITE_URL, '/');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<div class="admin-menu-overlay" id="adminMenuOverlay" aria-hidden="true"></div>
<button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-label="Ouvrir le menu">
    <i class="fas fa-bars"></i>
</button>

<div class="admin-wrap">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <span><i class="fas fa-cog"></i> P Record Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a href="<?php echo $adminBaseUrl; ?>/index.php" class="<?php echo (isset($currentPage) && $currentPage === 'index') ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
            <a href="<?php echo $adminBaseUrl; ?>/team.php" class="<?php echo (isset($currentPage) && $currentPage === 'team') ? 'active' : ''; ?>"><i class="fas fa-users"></i> Équipe</a>
            <a href="<?php echo $adminBaseUrl; ?>/productions.php" class="<?php echo (isset($currentPage) && $currentPage === 'productions') ? 'active' : ''; ?>"><i class="fas fa-compact-disc"></i> Productions</a>
            <a href="<?php echo $adminBaseUrl; ?>/artists.php" class="<?php echo (isset($currentPage) && $currentPage === 'artists') ? 'active' : ''; ?>"><i class="fas fa-microphone-alt"></i> Artistes</a>
            <a href="<?php echo $adminBaseUrl; ?>/events.php" class="<?php echo (isset($currentPage) && $currentPage === 'events') ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Événements</a>
            <a href="<?php echo $adminBaseUrl; ?>/appointments.php" class="<?php echo (isset($currentPage) && $currentPage === 'appointments') ? 'active' : ''; ?>"><i class="fas fa-calendar-check"></i> Rendez-vous</a>
            <a href="<?php echo $adminBaseUrl; ?>/contacts.php" class="<?php echo (isset($currentPage) && $currentPage === 'contacts') ? 'active' : ''; ?>"><i class="fas fa-envelope"></i> Messages contact</a>
        </nav>
        <div class="sidebar-divider"></div>
        <a href="<?php echo $siteBaseUrl; ?>"><i class="fas fa-external-link-alt"></i> Voir le site</a>
        <a href="<?php echo $adminBaseUrl; ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </aside>
    <main class="admin-main">
<script>
(function() {
    var toggle = document.getElementById('adminMenuToggle');
    var sidebar = document.getElementById('adminSidebar');
    var overlay = document.getElementById('adminMenuOverlay');
    if (toggle && sidebar && overlay) {
        function open() {
            sidebar.classList.add('is-open');
            overlay.classList.add('is-open');
        }
        function close() {
            sidebar.classList.remove('is-open');
            overlay.classList.remove('is-open');
        }
        toggle.addEventListener('click', function() {
            if (sidebar.classList.contains('is-open')) close(); else open();
        });
        overlay.addEventListener('click', close);
    }
})();
</script>
