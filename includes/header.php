<?php
$settings = $settings ?? [];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="EMEYA accompagne les jeunes et les femmes à Goma par l’agriculture intelligente, la formation pratique et l’entrepreneuriat agricole.">
    <title><?= h($settings['site_name'] ?? 'EMEYA') ?> - <?= h($settings['slogan'] ?? 'Cultiver l’avenir autrement.') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,500,0,0&family=Montserrat:wght@600;700;800&family=Open+Sans:wght@400;600;700&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <nav class="navbar" aria-label="Navigation principale">
        <a class="brand" href="/#accueil">
            <span class="brand-mark">E</span>
            <span>EMEYA</span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <div class="nav-links">
            <a href="/#accueil">Accueil</a>
            <a href="/#apropos">À propos</a>
            <a href="/#activites">Activités</a>
            <a href="/#impact">Impact</a>
            <a href="/#galerie">Galerie</a>
            <a href="/#blog">Blog</a>
            <a href="/#contact">Contact</a>
            <a class="btn btn-small" href="/#contact">Nous contacter</a>
        </div>
    </nav>
</header>
<main>
