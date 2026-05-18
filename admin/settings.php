<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $fields = ['site_name', 'slogan', 'email', 'phone', 'whatsapp', 'address', 'facebook', 'instagram', 'tiktok', 'linkedin'];
    $data = [];
    foreach ($fields as $field) {
        $data[$field] = trim((string) ($_POST[$field] ?? ''));
    }
    $stmt = $pdo->prepare('UPDATE site_settings SET site_name = :site_name, slogan = :slogan, email = :email, phone = :phone, whatsapp = :whatsapp, address = :address, facebook = :facebook, instagram = :instagram, tiktok = :tiktok, linkedin = :linkedin WHERE id = 1');
    $stmt->execute($data);
    flash('success', 'Réglages enregistrés.');
    header('Location: /admin/settings');
    exit;
}

$settings = one_row($pdo, 'site_settings');
admin_header('Réglages');
?>
<section class="panel form-panel">
    <h2>Informations du site</h2>
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-grid">
            <label>Nom du site <input type="text" name="site_name" value="<?= h($settings['site_name'] ?? '') ?>" required></label>
            <label>Slogan <input type="text" name="slogan" value="<?= h($settings['slogan'] ?? '') ?>"></label>
            <label>Email <input type="email" name="email" value="<?= h($settings['email'] ?? '') ?>"></label>
            <label>Téléphone <input type="text" name="phone" value="<?= h($settings['phone'] ?? '') ?>"></label>
            <label>WhatsApp <input type="text" name="whatsapp" value="<?= h($settings['whatsapp'] ?? '') ?>"></label>
            <label>Adresse <input type="text" name="address" value="<?= h($settings['address'] ?? '') ?>"></label>
            <label>Facebook <input type="url" name="facebook" value="<?= h($settings['facebook'] ?? '') ?>"></label>
            <label>Instagram <input type="url" name="instagram" value="<?= h($settings['instagram'] ?? '') ?>"></label>
            <label>TikTok <input type="url" name="tiktok" value="<?= h($settings['tiktok'] ?? '') ?>"></label>
            <label>LinkedIn <input type="url" name="linkedin" value="<?= h($settings['linkedin'] ?? '') ?>"></label>
        </div>
        <button type="submit">Enregistrer</button>
    </form>
</section>
<?php admin_footer(); ?>
