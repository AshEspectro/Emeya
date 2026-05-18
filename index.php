<?php
require_once __DIR__ . '/includes/functions.php';

start_secure_session();

$pdo = db();
track_visit($pdo);
$settings = one_row($pdo, 'site_settings');
$hero = one_row($pdo, 'hero_section');
$about = one_row($pdo, 'about_section');
$stats = active_items($pdo, 'statistics');
$activities = active_items($pdo, 'activities');
$impacts = active_items($pdo, 'impacts');
$gallery = active_items($pdo, 'gallery');
$blogPosts = active_items($pdo, 'blog_posts');
$partners = active_items($pdo, 'partners');

$statsCarousel = count($stats) > 3;
$activitiesCarousel = count($activities) > 3;
$impactsCarousel = count($impacts) > 3;
$galleryCarousel = count($gallery) > 3;
$blogCarousel = count($blogPosts) > 3;
$partnersCarousel = count($partners) > 3;

require __DIR__ . '/includes/header.php';
?>
<section class="hero" id="accueil" style="--hero-bg: url('/<?= h(($hero['background_image'] ?? '') ?: 'assets/images/hero-emeya.svg') ?>')">
    <div class="hero-overlay"></div>
    <div class="hero-content reveal">
        <p class="eyebrow">Agriculture intelligente à Goma</p>
        <h1><?= h($hero['title'] ?? 'Cultiver l’avenir autrement.') ?></h1>
        <p><?= h($hero['subtitle'] ?? 'EMEYA accompagne les jeunes et les femmes à travers une agriculture intelligente, moderne et rentable à Goma.') ?></p>
        <div class="hero-actions">
            <a class="btn" href="<?= h($hero['button1_link'] ?? '#apropos') ?>"><?= h($hero['button1_text'] ?? 'Découvrir le projet') ?></a>
            <a class="btn btn-outline" href="<?= h($hero['button2_link'] ?? '#contact') ?>"><?= h($hero['button2_text'] ?? 'Nous contacter') ?></a>
        </div>
    </div>
</section>

<section class="section about" id="apropos">
    <div class="container two-columns">
        <div class="reveal">
            <p class="section-kicker">À propos</p>
            <h2><?= h($about['title'] ?? 'À propos du projet EMEYA') ?></h2>
            <p><?= nl2br(h($about['content'] ?? 'EMEYA est un projet d’agriculture intelligente qui vise à améliorer les conditions de vie des jeunes et des femmes grâce à la formation pratique, l’agriculture sous serre, l’entrepreneuriat agricole et la commercialisation des produits agricoles.')) ?></p>
        </div>
        <div class="about-visual reveal">
            <img src="/<?= h(($about['image'] ?? '') ?: 'assets/images/about-emeya.svg') ?>" alt="Formation agricole EMEYA">
        </div>
    </div>
</section>

<section class="section stats-band">
    <div class="container">
        <div class="<?= $statsCarousel ? 'carousel stats-carousel' : '' ?>" <?= $statsCarousel ? 'data-carousel' : '' ?>>
            <div class="<?= $statsCarousel ? 'carousel-viewport' : '' ?>">
                <div class="stats-grid <?= $statsCarousel ? 'carousel-track' : '' ?>">
                    <?php foreach ($stats as $stat): ?>
                        <article class="stat-card reveal">
                            <span class="material-symbols-rounded stat-icon" aria-hidden="true"><?= h($stat['icon'] ?: 'eco') ?></span>
                            <strong><?= h($stat['number']) ?></strong>
                            <p><?= h($stat['label']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if ($statsCarousel): ?>
                <div class="carousel-controls">
                    <button class="carousel-button" type="button" data-carousel-prev aria-label="Statistiques précédentes"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.4 5.6 9 12l6.4 6.4-1.4 1.4L6.2 12 14 4.2z"/></svg></button>
                    <button class="carousel-button" type="button" data-carousel-next aria-label="Statistiques suivantes"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8.6 18.4 6.4-6.4-6.4-6.4L10 4.2l7.8 7.8-7.8 7.8z"/></svg></button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section" id="activites">
    <div class="container">
        <div class="section-heading reveal">
            <p class="section-kicker">Activités</p>
            <h2>Produire. Former. Transformer.</h2>
            <p>Des actions concrètes pour bâtir une agriculture rentable, durable et accessible aux communautés.</p>
        </div>
        <div class="<?= $activitiesCarousel ? 'carousel' : '' ?>" <?= $activitiesCarousel ? 'data-carousel' : '' ?>>
            <div class="<?= $activitiesCarousel ? 'carousel-viewport' : '' ?>">
                <div class="card-grid <?= $activitiesCarousel ? 'carousel-track' : '' ?>">
                    <?php foreach ($activities as $activity): ?>
                        <article class="feature-card reveal">
                            <span class="material-symbols-rounded feature-icon" aria-hidden="true"><?= h($activity['icon'] ?: 'eco') ?></span>
                            <h3><?= h($activity['title']) ?></h3>
                            <p><?= h($activity['description']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if ($activitiesCarousel): ?>
                <div class="carousel-controls">
                    <button class="carousel-button" type="button" data-carousel-prev aria-label="Activités précédentes"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.4 5.6 9 12l6.4 6.4-1.4 1.4L6.2 12 14 4.2z"/></svg></button>
                    <button class="carousel-button" type="button" data-carousel-next aria-label="Activités suivantes"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8.6 18.4 6.4-6.4-6.4-6.4L10 4.2l7.8 7.8-7.8 7.8z"/></svg></button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section impact" id="impact">
    <div class="container impact-layout">
        <div class="section-heading reveal">
            <p class="section-kicker">Impact</p>
            <h2>L’innovation agricole au service des communautés.</h2>
            <p>EMEYA aide les jeunes et les femmes à apprendre, produire et vendre leurs récoltes afin de générer des revenus stables et d’améliorer l’accès à une alimentation locale de qualité.</p>
        </div>
        <div class="<?= $impactsCarousel ? 'carousel impact-carousel' : '' ?>" <?= $impactsCarousel ? 'data-carousel' : '' ?>>
            <div class="<?= $impactsCarousel ? 'carousel-viewport' : '' ?>">
                <div class="impact-list <?= $impactsCarousel ? 'carousel-track' : '' ?>">
                    <?php foreach ($impacts as $impact): ?>
                        <article class="impact-item reveal">
                            <span class="material-symbols-rounded impact-icon" aria-hidden="true"><?= h($impact['icon'] ?: 'eco') ?></span>
                            <div>
                                <h3><?= h($impact['title']) ?></h3>
                                <p><?= h($impact['description']) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if ($impactsCarousel): ?>
                <div class="carousel-controls">
                    <button class="carousel-button" type="button" data-carousel-prev aria-label="Impacts précédents"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.4 5.6 9 12l6.4 6.4-1.4 1.4L6.2 12 14 4.2z"/></svg></button>
                    <button class="carousel-button" type="button" data-carousel-next aria-label="Impacts suivants"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8.6 18.4 6.4-6.4-6.4-6.4L10 4.2l7.8 7.8-7.8 7.8z"/></svg></button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section gallery" id="galerie">
    <div class="container">
        <div class="section-heading reveal">
            <p class="section-kicker">Galerie</p>
            <h2>Le terrain, la formation et la production.</h2>
        </div>
        <div class="<?= $galleryCarousel ? 'carousel' : '' ?>" <?= $galleryCarousel ? 'data-carousel' : '' ?>>
            <div class="<?= $galleryCarousel ? 'carousel-viewport' : '' ?>">
                <div class="gallery-grid <?= $galleryCarousel ? 'carousel-track' : '' ?>">
                    <?php foreach ($gallery as $item): ?>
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
            <?php if ($galleryCarousel): ?>
                <div class="carousel-controls">
                    <button class="carousel-button" type="button" data-carousel-prev aria-label="Images précédentes"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.4 5.6 9 12l6.4 6.4-1.4 1.4L6.2 12 14 4.2z"/></svg></button>
                    <button class="carousel-button" type="button" data-carousel-next aria-label="Images suivantes"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8.6 18.4 6.4-6.4-6.4-6.4L10 4.2l7.8 7.8-7.8 7.8z"/></svg></button>
                </div>
            <?php endif; ?>
        </div>
        <div class="section-more reveal">
            <a class="btn" href="/gallery">
                <span>Voir plus</span>
            </a>
        </div>
    </div>
</section>

<section class="section blog" id="blog">
    <div class="container">
        <div class="section-heading reveal">
            <p class="section-kicker">Blog</p>
            <h2>Actualités et apprentissages du terrain.</h2>
            <p>Suivez les avancées du projet, les formations et les histoires des communautés accompagnées par EMEYA.</p>
        </div>
        <div class="<?= $blogCarousel ? 'carousel' : '' ?>" <?= $blogCarousel ? 'data-carousel' : '' ?>>
            <div class="<?= $blogCarousel ? 'carousel-viewport' : '' ?>">
                <div class="blog-grid <?= $blogCarousel ? 'carousel-track' : '' ?>">
                    <?php foreach ($blogPosts as $post): ?>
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
            <?php if ($blogCarousel): ?>
                <div class="carousel-controls">
                    <button class="carousel-button" type="button" data-carousel-prev aria-label="Articles précédents"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.4 5.6 9 12l6.4 6.4-1.4 1.4L6.2 12 14 4.2z"/></svg></button>
                    <button class="carousel-button" type="button" data-carousel-next aria-label="Articles suivants"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8.6 18.4 6.4-6.4-6.4-6.4L10 4.2l7.8 7.8-7.8 7.8z"/></svg></button>
                </div>
            <?php endif; ?>
        </div>
        <div class="section-more reveal">
            <a class="btn" href="/blog">
                <span>Voir plus</span>
            </a>
        </div>
    </div>
</section>

<section class="section partners">
    <div class="container">
        <div class="section-heading reveal">
            <p class="section-kicker">Partenaires</p>
            <h2>Un réseau engagé autour des communautés.</h2>
        </div>
        <div class="<?= $partnersCarousel ? 'carousel partners-carousel' : '' ?>" <?= $partnersCarousel ? 'data-carousel data-carousel-autoplay' : '' ?>>
            <div class="<?= $partnersCarousel ? 'carousel-viewport' : '' ?>">
                <div class="partners-grid <?= $partnersCarousel ? 'carousel-track' : '' ?>">
                    <?php foreach ($partners as $partner): ?>
                        <a class="partner-card reveal" href="<?= h($partner['website'] ?: '#') ?>">
                            <?php if (!empty($partner['logo'])): ?><img src="/<?= h($partner['logo']) ?>" alt="<?= h($partner['name']) ?>"><?php endif; ?>
                            <span><?= h($partner['name']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section contact" id="contact">
    <div class="container two-columns">
        <div class="contact-info reveal">
            <p class="section-kicker">Contact</p>
            <h2>Parlons de l’avenir agricole de Mugunga / Lac-Vert.</h2>
            <p>Adresse : <?= h($settings['address'] ?? 'Goma – Mugunga / Lac-Vert') ?></p>
            <p>Email : <a href="mailto:<?= h($settings['email'] ?? '') ?>"><?= h($settings['email'] ?? 'contact@silusangana.group') ?></a></p>
            <p>Téléphone : <a href="tel:<?= h($settings['phone'] ?? '') ?>"><?= h($settings['phone'] ?? '+243 000 000 000') ?></a></p>
            <?php if (!empty($settings['whatsapp'])): ?>
                <a class="btn whatsapp" href="https://wa.me/<?= preg_replace('/\D+/', '', $settings['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="Contacter EMEYA sur WhatsApp">
                    <span class="whatsapp-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M16.75 13.96c.25.13.41.2.46.3.06.09.04.5-.11.95-.2.52-1.24 1-1.7 1.04-.44.04-.46.35-2.85-.64-2.42-1-3.94-3.42-4.06-3.58-.12-.17-.96-1.38-.92-2.61.05-1.22.69-1.8.95-2.04.24-.26.51-.29.68-.26h.47c.15 0 .36-.06.55.45l.69 1.87c.06.13.1.28.01.44l-.27.41-.39.42c-.12.12-.26.25-.12.5.12.26.62 1.09 1.32 1.78.91.88 1.71 1.17 1.95 1.31.25.12.39.11.54-.06l.81-.94c.19-.25.35-.19.58-.11l1.67.88M12 2a10 10 0 0 1 10 10 10 10 0 0 1-10 10c-1.97 0-3.8-.57-5.35-1.55L2 22l1.55-4.65A9.969 9.969 0 0 1 2 12 10 10 0 0 1 12 2m0 2a8 8 0 0 0-8 8c0 1.72.54 3.31 1.46 4.61L4.5 19.5l4.89-.96A7.95 7.95 0 0 0 12 20a8 8 0 0 0 8-8 8 8 0 0 0-8-8z"/>
                        </svg>
                    </span>
                    <span>Nous écrire sur WhatsApp</span>
                </a>
            <?php endif; ?>
        </div>
        <form class="contact-form reveal" method="post" action="/contact_submit">
            <?= csrf_field() ?>
            <?php if (isset($_GET['sent'])): ?><div class="form-success">Votre message a été envoyé avec succès.</div><?php endif; ?>
            <label>Nom complet <input type="text" name="name" required maxlength="120"></label>
            <label>Email <input type="email" name="email" required maxlength="160"></label>
            <label>Téléphone <input type="text" name="phone" maxlength="60"></label>
            <label>Sujet <input type="text" name="subject" required maxlength="160"></label>
            <label>Message <textarea name="message" rows="5" required></textarea></label>
            <button class="btn" type="submit">Envoyer le message</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
