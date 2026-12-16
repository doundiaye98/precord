<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$currentPage = 'contacts';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
        if (deleteContact((int) $_POST['id'])) {
            $message = 'Message supprimé.';
            $messageType = 'success';
        } else {
            $message = 'Erreur lors de la suppression.';
            $messageType = 'error';
        }
    } elseif ($_POST['action'] === 'status' && !empty($_POST['id']) && in_array($_POST['status'] ?? '', ['new', 'read', 'replied'])) {
        if (updateContactStatus((int) $_POST['id'], $_POST['status'])) {
            $message = 'Statut mis à jour.';
            $messageType = 'success';
        } else {
            $message = 'Erreur.';
            $messageType = 'error';
        }
    }
}

$contacts = getAllContacts();
$statusLabels = ['new' => 'Nouveau', 'read' => 'Lu', 'replied' => 'Répondu'];

$pageTitle = 'Messages contact';
require_once __DIR__ . '/header.php';
?>

<div class="admin-page-header">
    <h1><i class="fas fa-envelope"></i> Messages contact</h1>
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
            <th>Email</th>
            <th>Sujet</th>
            <th>Statut</th>
            <th class="actions">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($contacts as $c): ?>
            <tr>
                <td><?php echo date('d/m/Y H:i', strtotime($c['created_at'])); ?></td>
                <td><?php echo htmlspecialchars($c['name']); ?></td>
                <td><a href="mailto:<?php echo htmlspecialchars($c['email']); ?>"><?php echo htmlspecialchars($c['email']); ?></a></td>
                <td><?php echo htmlspecialchars($c['subject'] ?? '—'); ?></td>
                <td><span class="badge badge-<?php echo $c['status']; ?>"><?php echo $statusLabels[$c['status']] ?? $c['status']; ?></span></td>
                <td class="actions">
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="status">
                        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                        <select name="status" onchange="this.form.submit()" style="padding: 0.35rem; font-size: 0.85rem;">
                            <?php foreach ($statusLabels as $k => $l): ?>
                                <option value="<?php echo $k; ?>" <?php echo $c['status'] === $k ? 'selected' : ''; ?>><?php echo $l; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce message ?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                        <button type="submit" class="btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            <tr>
                <td colspan="6" style="font-size: 0.9rem; color: var(--text-secondary); background: rgba(0,0,0,0.2); padding: 1rem;">
                    <?php echo nl2br(htmlspecialchars($c['message'])); ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php if (empty($contacts)): ?>
    <p style="color: var(--text-muted);">Aucun message.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
