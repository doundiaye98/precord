<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
define('ADMIN_UPLOAD_BASE', dirname(__DIR__) . '/' . UPLOAD_DIR);

$currentPage = 'artists';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
        if (deleteArtist((int) $_POST['id'])) {
            $message = 'Artiste supprimé.';
            $messageType = 'success';
        } else {
            $message = 'Erreur lors de la suppression.';
            $messageType = 'error';
        }
    } elseif ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
        $data = [
            'name' => sanitize($_POST['name'] ?? ''),
            'bio' => sanitize($_POST['bio'] ?? ''),
            'genre' => sanitize($_POST['genre'] ?? '')
        ];
        $file = adminUploadImage('image');
        if ($file) $data['image'] = $file;
        if ($_POST['action'] === 'add' && $data['name']) {
            if (insertArtist($data)) {
                $message = 'Artiste ajouté.';
                $messageType = 'success';
            } else {
                $message = 'Erreur lors de l\'ajout.';
                $messageType = 'error';
            }
        } elseif ($_POST['action'] === 'edit' && !empty($_POST['id']) && $data['name']) {
            if (updateArtist((int) $_POST['id'], $data)) {
                $message = 'Artiste mis à jour.';
                $messageType = 'success';
            } else {
                $message = 'Erreur lors de la mise à jour.';
                $messageType = 'error';
            }
        }
    }
}

$artists = getAllArtists();
$editArtist = isset($_GET['edit']) && (int) $_GET['edit'] ? getArtistById((int) $_GET['edit']) : null;

$pageTitle = 'Artistes';
require_once __DIR__ . '/header.php';
?>

<div class="admin-page-header">
    <h1><i class="fas fa-microphone-alt"></i> Artistes</h1>
    <?php if (!$editArtist): ?>
        <a href="?add=1" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter un artiste</a>
    <?php else: ?>
        <a href="artists.php" class="btn btn-secondary">Annuler</a>
    <?php endif; ?>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<?php if (isset($_GET['add']) || $editArtist): ?>
    <div class="admin-form">
        <h2 style="margin-top: 0;"><?php echo $editArtist ? 'Modifier l\'artiste' : 'Nouvel artiste'; ?></h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $editArtist ? 'edit' : 'add'; ?>">
            <?php if ($editArtist): ?><input type="hidden" name="id" value="<?php echo $editArtist['id']; ?>"><?php endif; ?>
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="name" required value="<?php echo htmlspecialchars($editArtist['name'] ?? $_POST['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Genre</label>
                <input type="text" name="genre" value="<?php echo htmlspecialchars($editArtist['genre'] ?? $_POST['genre'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Bio</label>
                <textarea name="bio"><?php echo htmlspecialchars($editArtist['bio'] ?? $_POST['bio'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image" accept="image/*">
                <?php if (!empty($editArtist['image'])): ?>
                    <p style="margin-top: 0.5rem;"><img src="../uploads/<?php echo htmlspecialchars($editArtist['image']); ?>" alt="" class="thumb"> Image actuelle</p>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo $editArtist ? 'Enregistrer' : 'Ajouter'; ?></button>
            <a href="artists.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
<?php else: ?>
    <div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Genre</th>
                <th class="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($artists as $a): ?>
                <tr>
                    <td>
                        <?php if (!empty($a['image'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($a['image']); ?>" alt="" class="thumb">
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($a['name']); ?></td>
                    <td><?php echo htmlspecialchars($a['genre'] ?? '—'); ?></td>
                    <td class="actions">
                        <a href="?edit=<?php echo $a['id']; ?>">Modifier</a>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cet artiste ?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                            <button type="submit" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php if (empty($artists)): ?>
        <p style="color: var(--text-muted);">Aucun artiste. <a href="?add=1">Ajouter un artiste</a></p>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
