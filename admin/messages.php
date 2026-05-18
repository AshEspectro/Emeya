<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'read') {
        $stmt = $pdo->prepare('UPDATE contact_messages SET status = "read" WHERE id = ?');
        $stmt->execute([$id]);
        flash('success', 'Message marqué comme lu.');
    }
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id = ?');
        $stmt->execute([$id]);
        flash('success', 'Message supprimé.');
    }
    header('Location: /admin/messages');
    exit;
}

$rows = all_rows($pdo, 'contact_messages', 'created_at DESC');
admin_header('Messages');
?>
<section class="panel">
    <h2>Messages de contact</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Contact</th><th>Sujet</th><th>Message</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><strong><?= h($row['name']) ?></strong><br><?= h($row['email']) ?><br><?= h($row['phone']) ?></td>
                    <td><?= h($row['subject']) ?></td>
                    <td><?= nl2br(h($row['message'])) ?></td>
                    <td><?= h($row['created_at']) ?></td>
                    <td><?= status_badge($row['status'] === 'read' ? 'read' : 'unread') ?></td>
                    <td class="actions">
                        <?php if ($row['status'] !== 'read'): ?>
                            <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="read"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button type="submit">Marquer lu</button></form>
                        <?php endif; ?>
                        <form method="post" onsubmit="return confirm('Supprimer ce message ?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="link-danger" type="submit">Supprimer</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_footer(); ?>
