<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$currentPage = 'appointments';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
        if (deleteAppointment((int) $_POST['id'])) {
            $message = 'Rendez-vous supprimé.';
            $messageType = 'success';
        } else {
            $message = 'Erreur lors de la suppression.';
            $messageType = 'error';
        }
    } elseif ($_POST['action'] === 'status' && !empty($_POST['id']) && in_array($_POST['status'] ?? '', ['pending', 'confirmed', 'cancelled', 'completed'])) {
        if (updateAppointmentStatus((int) $_POST['id'], $_POST['status'])) {
            $message = 'Statut mis à jour.';
            $messageType = 'success';
        } else {
            $message = 'Erreur.';
            $messageType = 'error';
        }
    }
}

$appointments = getAllAppointments();
$statusLabels = ['pending' => 'En attente', 'confirmed' => 'Confirmé', 'cancelled' => 'Annulé', 'completed' => 'Terminé'];

$pageTitle = 'Rendez-vous';
require_once __DIR__ . '/header.php';
?>

<div class="admin-page-header">
    <h1><i class="fas fa-calendar-check"></i> Rendez-vous</h1>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<div class="admin-table-wrap">
<table class="admin-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Nom</th>
            <th>Email / Tél</th>
            <th>Service</th>
            <th>Statut</th>
            <th class="actions">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($appointments as $a): ?>
            <tr>
                <td><?php echo $a['event_date'] ? date('d/m/Y', strtotime($a['event_date'])) : '—'; ?><br><?php echo $a['event_time'] ? date('H:i', strtotime($a['event_time'])) : ''; ?></td>
                <td><?php echo htmlspecialchars($a['name']); ?></td>
                <td><?php echo htmlspecialchars($a['email']); ?><br><?php echo htmlspecialchars($a['phone'] ?? '—'); ?></td>
                <td><?php echo htmlspecialchars($a['service_type']); ?></td>
                <td><span class="badge badge-<?php echo $a['status']; ?>"><?php echo $statusLabels[$a['status']] ?? $a['status']; ?></span></td>
                <td class="actions">
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="status">
                        <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                        <select name="status" onchange="this.form.submit()" style="padding: 0.35rem; font-size: 0.85rem;">
                            <?php foreach ($statusLabels as $k => $l): ?>
                                <option value="<?php echo $k; ?>" <?php echo $a['status'] === $k ? 'selected' : ''; ?>><?php echo $l; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce rendez-vous ?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                        <button type="submit" class="btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php if (!empty($a['message']) || !empty($a['location']) || !empty($a['budget'])): ?>
                <tr>
                    <td colspan="6" style="font-size: 0.85rem; color: var(--text-muted); background: rgba(0,0,0,0.2);">
                        <?php if ($a['message']): ?>Message : <?php echo htmlspecialchars($a['message']); ?><br><?php endif; ?>
                        <?php if ($a['location']): ?>Lieu : <?php echo htmlspecialchars($a['location']); ?><br><?php endif; ?>
                        <?php if ($a['budget']): ?>Budget : <?php echo htmlspecialchars($a['budget']); ?><?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php if (empty($appointments)): ?>
    <p style="color: var(--text-muted);">Aucune demande de rendez-vous.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
