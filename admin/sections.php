<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        if (($_POST['section'] ?? '') === 'hero') {
            $background = upload_image('background_image', 'hero', trim((string) ($_POST['current_background_image'] ?? '')));
            $stmt = $pdo->prepare('UPDATE hero_section SET title = ?, subtitle = ?, button1_text = ?, button1_link = ?, button2_text = ?, button2_link = ?, background_image = ? WHERE id = 1');
            $stmt->execute([
                trim((string) $_POST['title']),
                trim((string) $_POST['subtitle']),
                trim((string) $_POST['button1_text']),
                trim((string) $_POST['button1_link']),
                trim((string) $_POST['button2_text']),
                trim((string) $_POST['button2_link']),
                $background,
            ]);
        }

        if (($_POST['section'] ?? '') === 'about') {
            $image = upload_image('image', 'about', trim((string) ($_POST['current_image'] ?? '')));
            $stmt = $pdo->prepare('UPDATE about_section SET title = ?, content = ?, image = ? WHERE id = 1');
            $stmt->execute([trim((string) $_POST['title']), trim((string) $_POST['content']), $image]);
        }

        flash('success', 'Section mise à jour.');
    } catch (Throwable $e) {
        flash('error', $e->getMessage());
    }
    header('Location: /admin/sections');
    exit;
}

$hero = one_row($pdo, 'hero_section');
$about = one_row($pdo, 'about_section');
admin_header('Sections');
?>
<section class="panel form-panel">
    <h2>Hero</h2>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="hero">
        <input type="hidden" name="current_background_image" value="<?= h($hero['background_image'] ?? '') ?>">
        <label>Titre <input type="text" name="title" value="<?= h($hero['title'] ?? '') ?>" required></label>
        <label>Sous-titre <textarea name="subtitle" rows="3" required><?= h($hero['subtitle'] ?? '') ?></textarea></label>
        <div class="form-grid">
            <label>Bouton 1 <input type="text" name="button1_text" value="<?= h($hero['button1_text'] ?? '') ?>"></label>
            <label>Lien bouton 1 <input type="text" name="button1_link" value="<?= h($hero['button1_link'] ?? '') ?>"></label>
            <label>Bouton 2 <input type="text" name="button2_text" value="<?= h($hero['button2_text'] ?? '') ?>"></label>
            <label>Lien bouton 2 <input type="text" name="button2_link" value="<?= h($hero['button2_link'] ?? '') ?>"></label>
        </div>
        <label>Image de fond <input type="file" name="background_image" accept="image/*"></label>
        <button type="submit">Enregistrer</button>
    </form>
</section>

<section class="panel form-panel">
    <h2>À propos</h2>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="about">
        <input type="hidden" name="current_image" value="<?= h($about['image'] ?? '') ?>">
        <label>Titre <input type="text" name="title" value="<?= h($about['title'] ?? '') ?>" required></label>
        <label>Contenu <textarea name="content" rows="7" required><?= h($about['content'] ?? '') ?></textarea></label>
        <label>Image <input type="file" name="image" accept="image/*"></label>
        <button type="submit">Enregistrer</button>
    </form>
</section>
<?php admin_footer(); ?>
