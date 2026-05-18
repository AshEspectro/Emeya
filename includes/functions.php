<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

function verify_csrf(): void
{
    start_secure_session();
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Jeton de sécurité invalide.');
    }
}

function flash(?string $type = null, ?string $message = null): ?array
{
    start_secure_session();
    if ($type && $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        return null;
    }

    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

function active_items(PDO $pdo, string $table): array
{
    $allowed = ['statistics', 'activities', 'impacts', 'gallery', 'partners', 'blog_posts'];
    if (!in_array($table, $allowed, true)) {
        return [];
    }

    $order = match ($table) {
        'gallery', 'partners' => 'id ASC',
        'blog_posts' => 'published_at DESC, id DESC',
        default => 'sort_order ASC, id ASC',
    };
    $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE status = 'active' ORDER BY {$order}");
    $stmt->execute();

    return $stmt->fetchAll();
}

function one_row(PDO $pdo, string $table): array
{
    $allowed = ['site_settings', 'hero_section', 'about_section'];
    if (!in_array($table, $allowed, true)) {
        return [];
    }

    $stmt = $pdo->prepare("SELECT * FROM {$table} ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    return $stmt->fetch() ?: [];
}

function upload_image(string $field, string $folder, string $current = ''): string
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $current;
    }

    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Le fichier n’a pas pu être téléversé.');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('La taille maximale autorisée est de 2 Mo.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Format d’image non autorisé.');
    }

    $baseDir = realpath(__DIR__ . '/../assets/uploads');
    $targetDir = realpath(__DIR__ . '/../assets/uploads/' . $folder);
    if (!$baseDir || !$targetDir || !str_starts_with($targetDir, $baseDir)) {
        throw new RuntimeException('Dossier de téléversement invalide.');
    }

    $name = bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
    $target = $targetDir . DIRECTORY_SEPARATOR . $name;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Impossible d’enregistrer l’image.');
    }

    return 'assets/uploads/' . $folder . '/' . $name;
}

function status_badge(string $status): string
{
    $label = $status === 'active' ? 'Actif' : ($status === 'read' ? 'Lu' : ($status === 'unread' ? 'Non lu' : 'Inactif'));
    $class = $status === 'active' || $status === 'read' ? 'badge badge-ok' : 'badge';
    return '<span class="' . $class . '">' . h($label) . '</span>';
}

function admin_header(string $title): void
{
    require_once __DIR__ . '/auth.php';
    require_admin();
    $current = basename($_SERVER['SCRIPT_NAME'], '.php');
    $nav = [
        'dashboard' => 'Tableau de bord',
        'sections' => 'Sections',
        'stats' => 'Statistiques',
        'activities' => 'Activités & Impact',
        'gallery' => 'Galerie',
        'blog' => 'Blog',
        'partners' => 'Partenaires',
        'messages' => 'Messages',
        'settings' => 'Réglages',
    ];
    ?>
    <!doctype html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= h($title) ?> - Admin EMEYA</title>
        <link rel="stylesheet" href="/assets/css/admin.css">
    </head>
    <body class="admin-body">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="/admin/dashboard">EMEYA</a>
        <nav>
            <?php foreach ($nav as $key => $label): ?>
                <a class="<?= $current === $key ? 'active' : '' ?>" href="/admin/<?= h($key) ?>" data-admin-tab><?= h($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <a class="logout-link" href="/admin/logout">Déconnexion</a>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <span>Administration</span>
                <h1><?= h($title) ?></h1>
            </div>
            <a class="site-link" href="/" target="_blank" rel="noopener">Voir le site</a>
        </header>
        <?php if ($flash = flash()): ?>
            <div class="notice <?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
        <?php endif; ?>
    <?php
}

function admin_footer(): void
{
    ?>
    </main>
    <script src="/assets/js/admin.js"></script>
    </body>
    </html>
    <?php
}

function handle_ordered_crud(PDO $pdo, string $table, array $fields, string $uploadFolder = ''): void
{
    $allowedTables = ['statistics', 'activities', 'impacts', 'gallery', 'partners', 'blog_posts'];
    if (!in_array($table, $allowedTables, true)) {
        throw new RuntimeException('Table non autorisée.');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['table'] ?? '') !== $table) {
        return;
    }

    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        $stmt = $pdo->prepare("DELETE FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        flash('success', 'Élément supprimé.');
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }

    $data = [];
    foreach ($fields as $field) {
        if ($field === 'image' || $field === 'logo') {
            $current = trim((string) ($_POST['current_' . $field] ?? ''));
            $data[$field] = upload_image($field, $uploadFolder, $current);
            continue;
        }

        $data[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    $data['status'] = ($_POST['status'] ?? 'inactive') === 'active' ? 'active' : 'inactive';

    if (in_array('sort_order', $fields, true)) {
        $data['sort_order'] = (int) ($data['sort_order'] ?: 0);
    }

    if ($id > 0) {
        $sets = implode(', ', array_map(fn ($field) => "{$field} = :{$field}", array_keys($data)));
        $data['id'] = $id;
        $stmt = $pdo->prepare("UPDATE {$table} SET {$sets} WHERE id = :id");
        $stmt->execute($data);
        flash('success', 'Élément mis à jour.');
    } else {
        $columns = implode(', ', array_keys($data));
        $params = ':' . implode(', :', array_keys($data));
        $stmt = $pdo->prepare("INSERT INTO {$table} ({$columns}) VALUES ({$params})");
        $stmt->execute($data);
        flash('success', 'Élément ajouté.');
    }

    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

function all_rows(PDO $pdo, string $table, string $order = 'id DESC'): array
{
    $allowed = ['statistics', 'activities', 'impacts', 'gallery', 'partners', 'blog_posts', 'contact_messages'];
    if (!in_array($table, $allowed, true)) {
        return [];
    }

    $stmt = $pdo->prepare("SELECT * FROM {$table} ORDER BY {$order}");
    $stmt->execute();
    return $stmt->fetchAll();
}

function slugify(string $value): string
{
    $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    $value = trim($value, '-');

    return $value !== '' ? $value : 'article';
}

function unique_slug(PDO $pdo, string $title, int $ignoreId = 0): string
{
    $base = slugify($title);
    $slug = $base;
    $counter = 2;

    while (true) {
        $stmt = $pdo->prepare('SELECT id FROM blog_posts WHERE slug = ? AND id <> ? LIMIT 1');
        $stmt->execute([$slug, $ignoreId]);
        if (!$stmt->fetch()) {
            return $slug;
        }

        $slug = $base . '-' . $counter;
        $counter++;
    }
}

function track_visit(PDO $pdo): void
{
    start_secure_session();

    if (empty($_SESSION['visitor_token'])) {
        $_SESSION['visitor_token'] = bin2hex(random_bytes(16));
    }

    if (!empty($_SESSION['visit_tracked'])) {
        return;
    }

    $sessionHash = hash('sha256', (string) $_SESSION['visitor_token']);
    $ipHash = hash('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? ''));
    $userAgent = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255);
    $pageUrl = substr((string) ($_SERVER['REQUEST_URI'] ?? '/'), 0, 255);

    try {
        $stmt = $pdo->prepare('INSERT INTO visitor_logs (session_hash, ip_hash, user_agent, page_url, visited_at) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$sessionHash, $ipHash, $userAgent, $pageUrl]);
        $_SESSION['visit_tracked'] = true;
    } catch (Throwable) {
        return;
    }
}

function monthly_visitors(PDO $pdo, int $months = 12): array
{
    $months = max(1, min(24, $months));
    $start = new DateTimeImmutable('first day of this month 00:00:00');
    $start = $start->modify('-' . ($months - 1) . ' months');

    $found = [];
    try {
        $stmt = $pdo->prepare("
            SELECT DATE_FORMAT(visited_at, '%Y-%m') AS month_key, COUNT(DISTINCT session_hash) AS visitors
            FROM visitor_logs
            WHERE visited_at >= ?
            GROUP BY month_key
            ORDER BY month_key ASC
        ");
        $stmt->execute([$start->format('Y-m-d H:i:s')]);

        foreach ($stmt->fetchAll() as $row) {
            $found[$row['month_key']] = (int) $row['visitors'];
        }
    } catch (Throwable) {
        $found = [];
    }

    $labels = [];
    $values = [];
    for ($i = 0; $i < $months; $i++) {
        $date = $start->modify('+' . $i . ' months');
        $key = $date->format('Y-m');
        $labels[] = $date->format('m/Y');
        $values[] = $found[$key] ?? 0;
    }

    return ['labels' => $labels, 'values' => $values];
}
