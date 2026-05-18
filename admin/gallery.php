<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = db();
try {
    handle_ordered_crud($pdo, 'gallery', ['title', 'description', 'image'], 'gallery');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM gallery WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$rows = all_rows($pdo, 'gallery', 'created_at DESC, id DESC');
admin_header('Galerie');
?>
<section class="panel form-panel">
    <h2><?= $edit ? 'Modifier une image' : 'Ajouter une image' ?></h2>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="table" value="gallery">
        <input type="hidden" name="id" value="<?= h((string) ($edit['id'] ?? 0)) ?>">
        <input type="hidden" name="current_image" value="<?= h($edit['image'] ?? '') ?>">
        <label>Titre <input type="text" name="title" value="<?= h($edit['title'] ?? '') ?>" required></label>
        <label>Description <textarea name="description" rows="4" required><?= h($edit['description'] ?? '') ?></textarea></label>
        <label>Image <input type="file" name="image" accept="image/*" <?= $edit ? '' : 'required' ?>></label>
        <label class="check"><input type="checkbox" name="status" value="active" <?= ($edit['status'] ?? 'active') === 'active' ? 'checked' : '' ?>> Actif</label>
        <button type="submit">Enregistrer</button>
    </form>
</section>
<section class="panel">
    <h2>Images publiées</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Image</th><th>Titre</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php if ($row['image']): ?><img class="thumb" src="/<?= h($row['image']) ?>" alt=""><?php endif; ?></td>
                    <td><?= h($row['title']) ?></td>
                    <td><?= status_badge($row['status']) ?></td>
                    <td class="actions">
                        <a href="/admin/gallery?edit=<?= (int) $row['id'] ?>">Modifier</a>
                        <form method="post" onsubmit="return confirm('Supprimer cette image ?')">
                            <?= csrf_field() ?><input type="hidden" name="table" value="gallery"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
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
