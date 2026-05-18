<?php
require_once __DIR__ . '/../includes/functions.php';

$pdo = db();
admin_header('Tableau de bord');

$counts = [];
foreach (['activities', 'gallery', 'blog_posts', 'contact_messages', 'partners'] as $table) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$table}");
    $stmt->execute();
    $counts[$table] = (int) $stmt->fetchColumn();
}
$latest = all_rows($pdo, 'contact_messages', 'created_at DESC LIMIT 5');
$visitorChart = monthly_visitors($pdo, 12);
$totalVisitors = array_sum($visitorChart['values']);
?>
<section class="dashboard-grid">
    <article class="summary-card"><span>Activités</span><strong><?= $counts['activities'] ?></strong></article>
    <article class="summary-card"><span>Images</span><strong><?= $counts['gallery'] ?></strong></article>
    <article class="summary-card"><span>Articles</span><strong><?= $counts['blog_posts'] ?></strong></article>
    <article class="summary-card"><span>Messages</span><strong><?= $counts['contact_messages'] ?></strong></article>
    <article class="summary-card"><span>Partenaires</span><strong><?= $counts['partners'] ?></strong></article>
</section>

<section class="panel chart-panel">
    <div class="panel-title">
        <div>
            <h2>Visiteurs par mois</h2>
            <p><?= h((string) $totalVisitors) ?> visiteurs sur les 12 derniers mois</p>
        </div>
    </div>
    <canvas id="visitorsChart" height="120" data-labels='<?= h(json_encode($visitorChart['labels'], JSON_UNESCAPED_UNICODE)) ?>' data-values='<?= h(json_encode($visitorChart['values'])) ?>'></canvas>
</section>

<section class="panel">
    <div class="panel-title">
        <h2>Messages récents</h2>
        <a href="/admin/messages">Tout voir</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nom</th><th>Sujet</th><th>Date</th><th>Statut</th></tr></thead>
            <tbody>
            <?php foreach ($latest as $message): ?>
                <tr>
                    <td><?= h($message['name']) ?></td>
                    <td><?= h($message['subject']) ?></td>
                    <td><?= h($message['created_at']) ?></td>
                    <td><?= status_badge($message['status'] === 'read' ? 'read' : 'unread') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_footer(); ?>
