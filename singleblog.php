<?php
require_once __DIR__ . '/includes/functions.php';

start_secure_session();

$pdo = db();
track_visit($pdo);
$settings = one_row($pdo, 'site_settings');
$slug = trim((string) ($_GET['slug'] ?? ''));

$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND status = 'active' LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
}

require __DIR__ . '/includes/header.php';
?>
<?php if (!$post): ?>
    <section class="section single-blog">
        <div class="container">
            <p class="section-kicker">Blog</p>
            <h1>Article introuvable</h1>
            <p>L’article demandé n’est pas disponible.</p>
            <a class="btn" href="/#blog">Retour au blog</a>
        </div>
    </section>
<?php else: ?>
    <article class="section single-blog">
        <div class="container single-blog-layout">
            <a class="text-link" href="/#blog">Retour au blog</a>
            <header>
                <p class="section-kicker">Blog EMEYA</p>
                <h1><?= h($post['title']) ?></h1>
                <time datetime="<?= h($post['published_at']) ?>"><?= h(date('d/m/Y', strtotime($post['published_at']))) ?></time>
            </header>
            <img class="single-blog-image" src="/<?= h($post['image'] ?: 'assets/images/gallery-production.svg') ?>" alt="<?= h($post['title']) ?>">
            <div class="single-blog-content">
                <?= nl2br(h($post['content'])) ?>
            </div>
        </div>
    </article>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
