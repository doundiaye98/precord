<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
define('ADMIN_UPLOAD_BASE', dirname(__DIR__) . '/' . UPLOAD_DIR);

$currentPage = 'events';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
        if (deleteEvent((int) $_POST['id'])) {
            $message = 'Événement supprimé.';
            $messageType = 'success';
        } else {
            $message = 'Erreur lors de la suppression.';
            $messageType = 'error';
        }
    } elseif ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
        $data = [
            'title' => sanitize($_POST['title'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'event_date' => !empty($_POST['event_date']) ? $_POST['event_date'] . (!empty($_POST['event_time']) ? ' ' . $_POST['event_time'] : ' 00:00:00') : null,
            'location' => sanitize($_POST['location'] ?? '')
        ];
        $file = adminUploadImage('image');
        if ($file) $data['image'] = $file;
        if ($_POST['action'] === 'add' && $data['title']) {
            if (insertEvent($data)) {
                $message = 'Événement ajouté.';
                $messageType = 'success';
            } else {
                $message = 'Erreur lors de l\'ajout.';
                $messageType = 'error';
            }
        } elseif ($_POST['action'] === 'edit' && !empty($_POST['id']) && $data['title']) {
            if (updateEvent((int) $_POST['id'], $data)) {
                $message = 'Événement mis à jour.';
                $messageType = 'success';
            } else {
                $message = 'Erreur lors de la mise à jour.';
                $messageType = 'error';
            }
        }
    }
}

$events = getAllEvents();
$editEvent = isset($_GET['edit']) && (int) $_GET['edit'] ? getEventById((int) $_GET['edit']) : null;
if ($editEvent && $editEvent['event_date']) {
    $dt = new DateTime($editEvent['event_date']);
    $editEvent['event_date_only'] = $dt->format('Y-m-d');
    $editEvent['event_time_only'] = $dt->format('H:i');
}

$pageTitle = 'Événements';
require_once __DIR__ . '/header.php';
?>

<div class="admin-page-header">
    <h1><i class="fas fa-calendar-alt"></i> Événements</h1>
    <?php if (!$editEvent): ?>
        <a href="?add=1" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter un événement</a>
    <?php else: ?>
        <a href="events.php" class="btn btn-secondary">Annuler</a>
    <?php endif; ?>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<?php if (isset($_GET['add']) || $editEvent): ?>
    <div class="admin-form">
        <h2 style="margin-top: 0;"><?php echo $editEvent ? 'Modifier l\'événement' : 'Nouvel événement'; ?></h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $editEvent ? 'edit' : 'add'; ?>">
            <?php if ($editEvent): ?><input type="hidden" name="id" value="<?php echo $editEvent['id']; ?>"><?php endif; ?>
            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="title" required value="<?php echo htmlspecialchars($editEvent['title'] ?? $_POST['title'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="event_date" value="<?php echo htmlspecialchars($editEvent['event_date_only'] ?? $_POST['event_date'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Heure</label>
                <input type="time" name="event_time" value="<?php echo htmlspecialchars($editEvent['event_time_only'] ?? $_POST['event_time'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Lieu</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($editEvent['location'] ?? $_POST['location'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description"><?php echo htmlspecialchars($editEvent['description'] ?? $_POST['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image" accept="image/*">
                <?php if (!empty($editEvent['image'])): ?>
                    <p style="margin-top: 0.5rem;"><img src="../uploads/<?php echo htmlspecialchars($editEvent['image']); ?>" alt="" class="thumb"> Image actuelle</p>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo $editEvent ? 'Enregistrer' : 'Ajouter'; ?></button>
            <a href="events.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
<?php else: ?>
    <div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Titre</th>
                <th>Date</th>
                <th>Lieu</th>
                <th class="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($events as $e): ?>
                <tr>
                    <td>
                        <?php if (!empty($e['image'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($e['image']); ?>" alt="" class="thumb">
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($e['title']); ?></td>
                    <td><?php echo $e['event_date'] ? date('d/m/Y H:i', strtotime($e['event_date'])) : '—'; ?></td>
                    <td><?php echo htmlspecialchars($e['location'] ?? '—'); ?></td>
                    <td class="actions">
                        <a href="?edit=<?php echo $e['id']; ?>">Modifier</a>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cet événement ?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $e['id']; ?>">
                            <button type="submit" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php if (empty($events)): ?>
        <p style="color: var(--text-muted);">Aucun événement. <a href="?add=1">Ajouter un événement</a></p>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
