<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
define('ADMIN_UPLOAD_BASE', dirname(__DIR__) . '/' . UPLOAD_DIR);

$currentPage = 'productions';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
        if (deleteProduction((int) $_POST['id'])) {
            $message = 'Production supprimée.';
            $messageType = 'success';
        } else {
            $message = 'Erreur lors de la suppression.';
            $messageType = 'error';
        }
    } elseif ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
        $data = [
            'title' => sanitize($_POST['title'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'release_date' => !empty($_POST['release_date']) ? $_POST['release_date'] : null,
            'genre' => sanitize($_POST['genre'] ?? ''),
            'status' => in_array($_POST['status'] ?? '', ['upcoming', 'released', 'archived']) ? $_POST['status'] : 'upcoming',
            'artist_id' => !empty($_POST['artist_id']) ? (int) $_POST['artist_id'] : null
        ];
        $file = adminUploadImage('cover_image');
        if ($file) $data['cover_image'] = $file;
        if ($_POST['action'] === 'add' && $data['title']) {
            if (insertProduction($data)) {
                $message = 'Production ajoutée.';
                $messageType = 'success';
            } else {
                $message = 'Erreur lors de l\'ajout.';
                $messageType = 'error';
            }
        } elseif ($_POST['action'] === 'edit' && !empty($_POST['id']) && $data['title']) {
            if (updateProduction((int) $_POST['id'], $data)) {
                $message = 'Production mise à jour.';
                $messageType = 'success';
            } else {
                $message = 'Erreur lors de la mise à jour.';
                $messageType = 'error';
            }
        }
    }
}

$productions = getAllProductions();
$artists = getAllArtists();
$editProd = isset($_GET['edit']) && (int) $_GET['edit'] ? getProductionById((int) $_GET['edit']) : null;

$pageTitle = 'Productions';
require_once __DIR__ . '/header.php';
?>

<div class="admin-page-header">
    <h1><i class="fas fa-compact-disc"></i> Productions</h1>
    <?php if (!$editProd): ?>
        <a href="?add=1" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter une production</a>
    <?php else: ?>
        <a href="productions.php" class="btn btn-secondary">Annuler</a>
    <?php endif; ?>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<?php if (isset($_GET['add']) || $editProd): ?>
    <div class="admin-form">
        <h2 style="margin-top: 0;"><?php echo $editProd ? 'Modifier la production' : 'Nouvelle production'; ?></h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $editProd ? 'edit' : 'add'; ?>">
            <?php if ($editProd): ?><input type="hidden" name="id" value="<?php echo $editProd['id']; ?>"><?php endif; ?>
            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="title" required value="<?php echo htmlspecialchars($editProd['title'] ?? $_POST['title'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Artiste</label>
                <select name="artist_id">
                    <option value="">— Aucun —</option>
                    <?php foreach ($artists as $a): ?>
                        <option value="<?php echo $a['id']; ?>" <?php echo (isset($editProd['artist_id']) && (int)$editProd['artist_id'] === (int)$a['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($a['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Genre</label>
                <input type="text" name="genre" value="<?php echo htmlspecialchars($editProd['genre'] ?? $_POST['genre'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Date de sortie</label>
                <input type="date" name="release_date" value="<?php echo !empty($editProd['release_date']) ? $editProd['release_date'] : ($_POST['release_date'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Statut</label>
                <select name="status">
                    <option value="upcoming" <?php echo (isset($editProd['status']) && $editProd['status'] === 'upcoming') ? 'selected' : ''; ?>>À venir</option>
                    <option value="released" <?php echo (isset($editProd['status']) && $editProd['status'] === 'released') ? 'selected' : ''; ?>>Sorti</option>
                    <option value="archived" <?php echo (isset($editProd['status']) && $editProd['status'] === 'archived') ? 'selected' : ''; ?>>Archivé</option>
                </select>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description"><?php echo htmlspecialchars($editProd['description'] ?? $_POST['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label>Image de couverture</label>
                <input type="file" name="cover_image" accept="image/*">
                <?php if (!empty($editProd['cover_image'])): ?>
                    <p style="margin-top: 0.5rem;"><img src="../uploads/<?php echo htmlspecialchars($editProd['cover_image']); ?>" alt="" class="thumb"> Image actuelle</p>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo $editProd ? 'Enregistrer' : 'Ajouter'; ?></button>
            <a href="productions.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
<?php else: ?>
    <div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Cover</th>
                <th>Titre</th>
                <th>Artiste</th>
                <th>Genre</th>
                <th>Statut</th>
                <th class="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productions as $p): ?>
                <tr>
                    <td>
                        <?php if (!empty($p['cover_image'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($p['cover_image']); ?>" alt="" class="thumb">
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($p['title']); ?></td>
                    <td><?php echo htmlspecialchars($p['artist_name'] ?? '—'); ?></td>
                    <td><?php echo htmlspecialchars($p['genre'] ?? '—'); ?></td>
                    <td><span class="badge badge-<?php echo $p['status']; ?>"><?php echo $p['status'] === 'released' ? 'Sorti' : ($p['status'] === 'upcoming' ? 'À venir' : 'Archivé'); ?></span></td>
                    <td class="actions">
                        <a href="?edit=<?php echo $p['id']; ?>">Modifier</a>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cette production ?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                            <button type="submit" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php if (empty($productions)): ?>
        <p style="color: var(--text-muted);">Aucune production. <a href="?add=1">Ajouter une production</a></p>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
