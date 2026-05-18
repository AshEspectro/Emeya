<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = db();
try {
    handle_ordered_crud($pdo, 'activities', ['title', 'description', 'icon', 'sort_order']);
    handle_ordered_crud($pdo, 'impacts', ['title', 'description', 'icon', 'sort_order']);
} catch (Throwable $e) {
    flash('error', $e->getMessage());
}

$type = $_GET['type'] ?? 'activities';
$type = $type === 'impacts' ? 'impacts' : 'activities';
$stmt = null;
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM {$type} WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}

$activities = all_rows($pdo, 'activities', 'sort_order ASC, id ASC');
$impacts = all_rows($pdo, 'impacts', 'sort_order ASC, id ASC');
admin_header('Activités & Impact');

function render_activity_form(?array $edit, string $type): void
{
    ?>
    <section class="panel form-panel">
        <h2><?= $edit ? 'Modifier' : 'Ajouter' ?> <?= $type === 'impacts' ? 'un impact' : 'une activité' ?></h2>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="table" value="<?= h($type) ?>">
            <input type="hidden" name="id" value="<?= h((string) ($edit['id'] ?? 0)) ?>">
            <label>Titre <input type="text" name="title" value="<?= h($edit['title'] ?? '') ?>" required></label>
            <label>Description <textarea name="description" rows="4" required><?= h($edit['description'] ?? '') ?></textarea></label>
            <div class="form-grid">
                <label>Icône Material <input type="text" name="icon" value="<?= h($edit['icon'] ?? '') ?>" placeholder="agriculture"></label>
                <label>Ordre <input type="number" name="sort_order" value="<?= h((string) ($edit['sort_order'] ?? 0)) ?>"></label>
            </div>
            <label class="check"><input type="checkbox" name="status" value="active" <?= ($edit['status'] ?? 'active') === 'active' ? 'checked' : '' ?>> Actif</label>
            <button type="submit">Enregistrer</button>
        </form>
    </section>
    <?php
}

render_activity_form($edit, $type);
?>
<section class="panel">
    <div class="panel-title"><h2>Activités</h2><a href="/admin/activities?type=activities">Ajouter une activité</a></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Titre</th><th>Ordre</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($activities as $row): ?>
                <tr>
                    <td><?= h($row['title']) ?></td><td><?= h((string) $row['sort_order']) ?></td><td><?= status_badge($row['status']) ?></td>
                    <td class="actions"><a href="/admin/activities?type=activities&edit=<?= (int) $row['id'] ?>">Modifier</a><form method="post" onsubmit="return confirm('Supprimer cet élément ?')"><?= csrf_field() ?><input type="hidden" name="table" value="activities"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="link-danger" type="submit">Supprimer</button></form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<section class="panel">
    <div class="panel-title"><h2>Impact</h2><a href="/admin/activities?type=impacts">Ajouter un impact</a></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Titre</th><th>Ordre</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($impacts as $row): ?>
                <tr>
                    <td><?= h($row['title']) ?></td><td><?= h((string) $row['sort_order']) ?></td><td><?= status_badge($row['status']) ?></td>
                    <td class="actions"><a href="/admin/activities?type=impacts&edit=<?= (int) $row['id'] ?>">Modifier</a><form method="post" onsubmit="return confirm('Supprimer cet élément ?')"><?= csrf_field() ?><input type="hidden" name="table" value="impacts"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="link-danger" type="submit">Supprimer</button></form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_footer(); ?>
