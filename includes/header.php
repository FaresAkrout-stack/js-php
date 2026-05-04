<?php require_once __DIR__ . '/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' — ' : '' ?><?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/public/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="<?= SITE_URL ?>/index.php" class="logo"><?= SITE_NAME ?></a>
        <div class="nav-links">
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <a href="<?= SITE_URL ?>/pages/services.php">Services</a>
            <?php if (isLoggedIn()): ?>
                <a href="<?= SITE_URL ?>/pages/compte.php">Mon Compte</a>
                <a href="<?= SITE_URL ?>/pages/reservations.php">Réservations</a>
                <?php if (isAdmin()): ?>
                    <a href="<?= SITE_URL ?>/admin/index.php" class="btn-admin">Administration</a>
                <?php endif; ?>
                <a href="<?= SITE_URL ?>/pages/logout.php" class="btn-logout">Déconnexion</a>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/pages/login.php" class="btn-nav">Connexion</a>
                <a href="<?= SITE_URL ?>/pages/register.php" class="btn-nav btn-primary-nav">S'inscrire</a>
            <?php endif; ?>
        </div>
        <button class="burger" id="burger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<main class="main-content">
<?php
$flash = getFlash();
if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] ?>" id="flash-msg">
        <?= sanitize($flash['message']) ?>
        <button onclick="this.parentElement.remove()" class="flash-close">&times;</button>
    </div>
<?php endif; ?>
