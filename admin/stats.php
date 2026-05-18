<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = db();
try {
    handle_ordered_crud($pdo, 'statistics', ['number', 'label', 'icon', 'sort_order']);
} catch (Throwable $e) {
    flash('error', $e->getMessage());
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM statistics WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$rows = all_rows($pdo, 'statistics', 'sort_order ASC, id ASC');
admin_header('Statistiques');
?>
<section class="panel form-panel">
    <h2><?= $edit ? 'Modifier une statistique' : 'Ajouter une statistique' ?></h2>
    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="table" value="statistics">
        <input type="hidden" name="id" value="<?= h((string) ($edit['id'] ?? 0)) ?>">
        <div class="form-grid">
            <label>Nombre <input type="text" name="number" value="<?= h($edit['number'] ?? '') ?>" required></label>
            <label>Libellé <input type="text" name="label" value="<?= h($edit['label'] ?? '') ?>" required></label>
            <label>Icône Material <input type="text" name="icon" value="<?= h($edit['icon'] ?? '') ?>" placeholder="groups"></label>
            <label>Ordre <input type="number" name="sort_order" value="<?= h((string) ($edit['sort_order'] ?? 0)) ?>"></label>
        </div>
        <label class="check"><input type="checkbox" name="status" value="active" <?= ($edit['status'] ?? 'active') === 'active' ? 'checked' : '' ?>> Actif</label>
        <button type="submit">Enregistrer</button>
    </form>
</section>

<section class="panel">
    <h2>Liste des statistiques</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nombre</th><th>Libellé</th><th>Icône</th><th>Ordre</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= h($row['number']) ?></td>
                    <td><?= h($row['label']) ?></td>
                    <td><?= h($row['icon']) ?></td>
                    <td><?= h((string) $row['sort_order']) ?></td>
                    <td><?= status_badge($row['status']) ?></td>
                    <td class="actions">
                        <a href="/admin/stats?edit=<?= (int) $row['id'] ?>">Modifier</a>
                        <form method="post" onsubmit="return confirm('Supprimer cet élément ?')">
                            <?= csrf_field() ?><input type="hidden" name="table" value="statistics"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <button class="link-danger" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_footer(); ?>
