<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['table'] ?? '') === 'blog_posts') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete' && $id > 0) {
            $stmt = $pdo->prepare('DELETE FROM blog_posts WHERE id = ?');
            $stmt->execute([$id]);
            flash('success', 'Article supprimé.');
            header('Location: /admin/blog');
            exit;
        }

        $title = trim((string) ($_POST['title'] ?? ''));
        $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
        $content = trim((string) ($_POST['content'] ?? ''));
        $publishedAt = trim((string) ($_POST['published_at'] ?? date('Y-m-d')));
        $status = ($_POST['status'] ?? 'inactive') === 'active' ? 'active' : 'inactive';
        $slug = unique_slug($pdo, $title, $id);
        $image = upload_image('image', 'blog', trim((string) ($_POST['current_image'] ?? '')));

        if ($title === '' || $excerpt === '' || $content === '') {
            throw new RuntimeException('Le titre, le résumé et le contenu sont obligatoires.');
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE blog_posts SET title = ?, slug = ?, excerpt = ?, content = ?, image = ?, status = ?, published_at = ? WHERE id = ?');
            $stmt->execute([$title, $slug, $excerpt, $content, $image, $status, $publishedAt, $id]);
            flash('success', 'Article mis à jour.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO blog_posts (title, slug, excerpt, content, image, status, published_at, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
            $stmt->execute([$title, $slug, $excerpt, $content, $image, $status, $publishedAt]);
            flash('success', 'Article ajouté.');
        }
    } catch (Throwable $e) {
        flash('error', $e->getMessage());
    }

    header('Location: /admin/blog');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}

$rows = all_rows($pdo, 'blog_posts', 'published_at DESC, id DESC');
admin_header('Blog');
?>
<section class="panel form-panel">
    <h2><?= $edit ? 'Modifier un article' : 'Ajouter un article' ?></h2>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="table" value="blog_posts">
        <input type="hidden" name="id" value="<?= h((string) ($edit['id'] ?? 0)) ?>">
        <input type="hidden" name="current_image" value="<?= h($edit['image'] ?? '') ?>">
        <div class="form-grid">
            <label>Titre <input type="text" name="title" value="<?= h($edit['title'] ?? '') ?>" required></label>
            <label>Date <input type="date" name="published_at" value="<?= h(substr((string) ($edit['published_at'] ?? date('Y-m-d')), 0, 10)) ?>" required></label>
        </div>
        <label>Résumé <textarea name="excerpt" rows="3" required><?= h($edit['excerpt'] ?? '') ?></textarea></label>
        <label>Contenu <textarea name="content" rows="9" required><?= h($edit['content'] ?? '') ?></textarea></label>
        <label>Image <input type="file" name="image" accept="image/*"></label>
        <label class="check"><input type="checkbox" name="status" value="active" <?= ($edit['status'] ?? 'active') === 'active' ? 'checked' : '' ?>> Actif</label>
        <button type="submit">Enregistrer</button>
    </form>
</section>

<section class="panel">
    <h2>Articles</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Image</th><th>Titre</th><th>Slug</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php if ($row['image']): ?><img class="thumb" src="/<?= h($row['image']) ?>" alt=""><?php endif; ?></td>
                    <td><?= h($row['title']) ?></td>
                    <td><?= h($row['slug']) ?></td>
                    <td><?= h($row['published_at']) ?></td>
                    <td><?= status_badge($row['status']) ?></td>
                    <td class="actions">
                        <a href="/admin/blog?edit=<?= (int) $row['id'] ?>">Modifier</a>
                        <a href="/blog/<?= h($row['slug']) ?>" target="_blank" rel="noopener">Voir</a>
                        <form method="post" onsubmit="return confirm('Supprimer cet article ?')">
                            <?= csrf_field() ?><input type="hidden" name="table" value="blog_posts"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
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
