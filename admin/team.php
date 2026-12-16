<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
define('ADMIN_UPLOAD_BASE', dirname(__DIR__) . '/' . UPLOAD_DIR);

$currentPage = 'team';
$message = '';
$messageType = '';

// Suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && !empty($_POST['id'])) {
    if (deleteTeamMember((int) $_POST['id'])) {
        $message = 'Membre supprimé.';
        $messageType = 'success';
    } else {
        $message = 'Erreur lors de la suppression.';
        $messageType = 'error';
    }
}

// Ajout / Modification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && in_array($_POST['action'], ['add', 'edit'])) {
    $data = [
        'name' => sanitize($_POST['name'] ?? ''),
        'role' => sanitize($_POST['role'] ?? ''),
        'bio' => sanitize($_POST['bio'] ?? ''),
        'email' => sanitize($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'social_facebook' => sanitize($_POST['social_facebook'] ?? ''),
        'social_twitter' => sanitize($_POST['social_twitter'] ?? ''),
        'social_instagram' => sanitize($_POST['social_instagram'] ?? ''),
        'social_linkedin' => sanitize($_POST['social_linkedin'] ?? ''),
        'display_order' => (int) ($_POST['display_order'] ?? 0)
    ];
    $file = adminUploadImage('image');
    if ($file) {
        $data['image'] = $file;
    }
    if ($_POST['action'] === 'add') {
        if ($data['name'] && $data['role']) {
            if (insertTeamMember($data)) {
                $message = 'Membre ajouté.';
                $messageType = 'success';
            } else {
                $message = 'Erreur lors de l\'ajout.';
                $messageType = 'error';
            }
        } else {
            $message = 'Nom et rôle requis.';
            $messageType = 'error';
        }
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id && $data['name'] && $data['role']) {
            if (updateTeamMember($id, $data)) {
                $message = 'Membre mis à jour.';
                $messageType = 'success';
            } else {
                $message = 'Erreur lors de la mise à jour.';
                $messageType = 'error';
            }
        }
    }
}

$members = getAllTeamMembers();
$editMember = null;
if (isset($_GET['edit']) && (int) $_GET['edit']) {
    $editMember = getTeamMemberById((int) $_GET['edit']);
}

$pageTitle = 'Équipe';
require_once __DIR__ . '/header.php';
?>

<div class="admin-page-header">
    <h1><i class="fas fa-users"></i> Équipe</h1>
    <div class="admin-actions">
        <?php if (!$editMember): ?>
            <a href="?add=1" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter un membre</a>
        <?php else: ?>
            <a href="team.php" class="btn btn-secondary">Annuler</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<?php if (isset($_GET['add']) || $editMember): ?>
    <div class="admin-form">
        <h2 style="margin-top: 0;"><?php echo $editMember ? 'Modifier le membre' : 'Nouveau membre'; ?></h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $editMember ? 'edit' : 'add'; ?>">
            <?php if ($editMember): ?><input type="hidden" name="id" value="<?php echo $editMember['id']; ?>"><?php endif; ?>
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="name" required value="<?php echo htmlspecialchars($editMember['name'] ?? $_POST['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Rôle / Poste *</label>
                <input type="text" name="role" required value="<?php echo htmlspecialchars($editMember['role'] ?? $_POST['role'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Bio</label>
                <textarea name="bio"><?php echo htmlspecialchars($editMember['bio'] ?? $_POST['bio'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label>Photo</label>
                <input type="file" name="image" accept="image/*">
                <?php if (!empty($editMember['image'])): ?>
                    <p style="margin-top: 0.5rem;"><img src="../uploads/<?php echo htmlspecialchars($editMember['image']); ?>" alt="" class="thumb"> Image actuelle</p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($editMember['email'] ?? $_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($editMember['phone'] ?? $_POST['phone'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Ordre d'affichage</label>
                <input type="number" name="display_order" value="<?php echo (int)($editMember['display_order'] ?? $_POST['display_order'] ?? 0); ?>">
            </div>
            <div class="form-group">
                <label>Réseaux (optionnel)</label>
                <input type="text" name="social_facebook" placeholder="Facebook" value="<?php echo htmlspecialchars($editMember['social_facebook'] ?? $_POST['social_facebook'] ?? ''); ?>">
                <input type="text" name="social_twitter" placeholder="Twitter" value="<?php echo htmlspecialchars($editMember['social_twitter'] ?? $_POST['social_twitter'] ?? ''); ?>" style="margin-top: 0.5rem;">
                <input type="text" name="social_instagram" placeholder="Instagram" value="<?php echo htmlspecialchars($editMember['social_instagram'] ?? $_POST['social_instagram'] ?? ''); ?>" style="margin-top: 0.5rem;">
                <input type="text" name="social_linkedin" placeholder="LinkedIn" value="<?php echo htmlspecialchars($editMember['social_linkedin'] ?? $_POST['social_linkedin'] ?? ''); ?>" style="margin-top: 0.5rem;">
            </div>
            <button type="submit" class="btn btn-primary"><?php echo $editMember ? 'Enregistrer' : 'Ajouter'; ?></button>
            <a href="team.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
<?php else: ?>
    <div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Nom</th>
                <th>Rôle</th>
                <th>Ordre</th>
                <th class="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td>
                        <?php if (!empty($m['image'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($m['image']); ?>" alt="" class="thumb">
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($m['name']); ?></td>
                    <td><?php echo htmlspecialchars($m['role']); ?></td>
                    <td><?php echo (int) $m['display_order']; ?></td>
                    <td class="actions">
                        <a href="?edit=<?php echo $m['id']; ?>">Modifier</a>
                        <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Supprimer ce membre ?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                            <button type="submit" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php if (empty($members)): ?>
        <p style="color: var(--text-muted);">Aucun membre. <a href="?add=1">Ajouter un membre</a></p>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
