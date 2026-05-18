<?php
require_once __DIR__ . '/includes/functions.php';

start_secure_session();

$pdo = db();
track_visit($pdo);
$settings = one_row($pdo, 'site_settings');
$items = active_items($pdo, 'gallery');

require __DIR__ . '/includes/header.php';
?>
<section class="section gallery archive-page">
    <div class="container">
        <div class="section-heading reveal">
            <p class="section-kicker">Galerie</p>
            <h1>Toutes les images EMEYA</h1>
            <p>Un aperçu complet des activités, formations, serres et moments de terrain du projet.</p>
        </div>
        <div class="gallery-grid archive-grid">
            <?php foreach ($items as $item): ?>
                <article class="gallery-card reveal">
                    <img src="/<?= h($item['image']) ?>" alt="<?= h($item['title']) ?>">
                    <div>
                        <h3><?= h($item['title']) ?></h3>
                        <p><?= h($item['description']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
