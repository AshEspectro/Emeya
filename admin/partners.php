<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = db();
try {
    handle_ordered_crud($pdo, 'partners', ['name', 'website', 'logo'], 'partners');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM partners WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$rows = all_rows($pdo, 'partners', 'id ASC');
admin_header('Partenaires');
?>
<section class="panel form-panel">
    <h2><?= $edit ? 'Modifier un partenaire' : 'Ajouter un partenaire' ?></h2>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="table" value="partners">
        <input type="hidden" name="id" value="<?= h((string) ($edit['id'] ?? 0)) ?>">
        <input type="hidden" name="current_logo" value="<?= h($edit['logo'] ?? '') ?>">
        <label>Nom <input type="text" name="name" value="<?= h($edit['name'] ?? '') ?>" required></label>
        <label>Site web <input type="url" name="website" value="<?= h($edit['website'] ?? '') ?>"></label>
        <label>Logo <input type="file" name="logo" accept="image/*"></label>
        <label class="check"><input type="checkbox" name="status" value="active" <?= ($edit['status'] ?? 'active') === 'active' ? 'checked' : '' ?>> Actif</label>
        <button type="submit">Enregistrer</button>
    </form>
</section>
<section class="panel">
    <h2>Liste des partenaires</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Logo</th><th>Nom</th><th>Site</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php if ($row['logo']): ?><img class="thumb" src="/<?= h($row['logo']) ?>" alt=""><?php endif; ?></td>
                    <td><?= h($row['name']) ?></td>
                    <td><?= h($row['website']) ?></td>
                    <td><?= status_badge($row['status']) ?></td>
                    <td class="actions">
                        <a href="/admin/partners?edit=<?= (int) $row['id'] ?>">Modifier</a>
                        <form method="post" onsubmit="return confirm('Supprimer ce partenaire ?')">
                            <?= csrf_field() ?><input type="hidden" name="table" value="partners"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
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
