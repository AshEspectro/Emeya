<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function is_admin(): bool
{
    start_secure_session();
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: /admin/login');
        exit;
    }
}
