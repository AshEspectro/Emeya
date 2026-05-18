<?php
require_once __DIR__ . '/../includes/functions.php';

start_secure_session();
if (!empty($_SESSION['admin_id'])) {
    header('Location: /admin/dashboard');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: /admin/dashboard');
        exit;
    }

    $error = 'Identifiants incorrects.';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Admin EMEYA</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="login-body">
    <form class="login-card" method="post">
        <?= csrf_field() ?>
        <span class="login-mark">E</span>
        <h1>Administration EMEYA</h1>
        <p>Connectez-vous pour gérer le contenu du site.</p>
        <?php if ($error): ?><div class="notice error"><?= h($error) ?></div><?php endif; ?>
        <label>Nom d’utilisateur <input type="text" name="username" required autofocus></label>
        <label>Mot de passe <input type="password" name="password" required></label>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
