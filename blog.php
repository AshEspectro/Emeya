<?php
require_once __DIR__ . '/includes/functions.php';

start_secure_session();

$pdo = db();
track_visit($pdo);
$settings = one_row($pdo, 'site_settings');
$posts = active_items($pdo, 'blog_posts');

require __DIR__ . '/includes/header.php';
?>
<section class="section blog archive-page">
    <div class="container">
        <div class="section-heading reveal">
            <p class="section-kicker">Blog</p>
            <h1>Tous les articles EMEYA</h1>
            <p>Retrouvez les actualités, les apprentissages du terrain et les avancées du projet.</p>
        </div>
        <div class="blog-grid archive-grid">
            <?php foreach ($posts as $post): ?>
                <article class="blog-card reveal">
                    <a href="/blog/<?= h($post['slug']) ?>">
                        <img src="/<?= h($post['image'] ?: 'assets/images/gallery-production.svg') ?>" alt="<?= h($post['title']) ?>">
                    </a>
                    <div>
                        <time datetime="<?= h($post['published_at']) ?>"><?= h(date('d/m/Y', strtotime($post['published_at']))) ?></time>
                        <h3><a href="/blog/<?= h($post['slug']) ?>"><?= h($post['title']) ?></a></h3>
                        <p><?= h($post['excerpt']) ?></p>
                        <a class="text-link" href="/blog/<?= h($post['slug']) ?>">Lire l’article</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
