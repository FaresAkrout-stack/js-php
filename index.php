<?php
$pageTitle = 'Accueil';
require_once __DIR__ . '/includes/header.php';
$db = getDB();
$services = $db->query("SELECT * FROM services WHERE disponible=1 LIMIT 6")->fetchAll();
?>

<section style="background: linear-gradient(180deg, #111 0%, #0a0a0a 100%); border-bottom: 1px solid rgba(255,255,255,0.05);">
    <div class="hero">
        <div class="hero-text">
            <span class="hero-badge">✦ Plateforme de services</span>
            <h1>Des services <span>web</span> sur mesure pour vous</h1>
            <p>Réservez et commandez des prestations professionnelles en toute simplicité. Expertise, qualité et réactivité.</p>
            <div class="hero-actions">
                <a href="pages/services.php" class="btn btn-gold">Voir les services</a>
                <?php if (!isLoggedIn()): ?>
                    <a href="pages/register.php" class="btn btn-outline">Créer un compte</a>
                <?php else: ?>
                    <a href="pages/reservations.php" class="btn btn-outline">Mes réservations</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-card featured">
                <div class="hero-card-icon">🚀</div>
                <h4>Démarrage rapide</h4>
                <p>Réservation en quelques clics</p>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon">🛡️</div>
                <h4>Sécurisé</h4>
                <p>Données protégées</p>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon">📊</div>
                <h4>Suivi</h4>
                <p>Tableau de bord complet</p>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon">💬</div>
                <h4>Support</h4>
                <p>Assistance dédiée</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-container">
        <div class="section-header">
            <h2>Nos services populaires</h2>
            <p>Découvrez notre catalogue et réservez ou commandez directement en ligne.</p>
        </div>
        <div class="cards-grid">
            <?php foreach ($services as $s): ?>
            <div class="card">
                <div class="card-icon">
                    <?php
                    $icons = ['💻','🎨','⚙️','📱','🔧','📚'];
                    echo $icons[$s['id'] % count($icons)];
                    ?>
                </div>
                <h3><?= sanitize($s['nom']) ?></h3>
                <p><?= sanitize(substr($s['description'], 0, 80)) ?>...</p>
                <div class="card-price"><?= number_format($s['prix'], 0) ?> <span>DT</span></div>
                <div class="card-actions">
                    <?php if (isLoggedIn()): ?>
                        <a href="pages/services.php?id=<?= $s['id'] ?>" class="btn btn-gold btn-sm">Réserver</a>
                        <a href="pages/services.php?id=<?= $s['id'] ?>&action=commander" class="btn btn-outline btn-sm">Commander</a>
                    <?php else: ?>
                        <a href="pages/login.php" class="btn btn-gold btn-sm">Connexion requise</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center; margin-top:2.5rem;">
            <a href="pages/services.php" class="btn btn-outline">Voir tous les services →</a>
        </div>
    </div>
</section>

<section class="section" style="background: var(--dark-2); border-top: 1px solid rgba(255,255,255,0.05);">
    <div class="section-container">
        <div class="section-header">
            <h2>Pourquoi nous choisir ?</h2>
        </div>
        <div class="stats-grid" style="max-width:800px; margin: 0 auto 0;">
            <?php
            $stats = $db->query("SELECT COUNT(*) as u FROM users WHERE role='user'")->fetch();
            $rStats = $db->query("SELECT COUNT(*) as r FROM reservations")->fetch();
            $cStats = $db->query("SELECT COUNT(*) as c FROM commandes")->fetch();
            $sStats = $db->query("SELECT COUNT(*) as s FROM services WHERE disponible=1")->fetch();
            ?>
            <div class="stat-card" style="text-align:center;">
                <div class="stat-label">Clients</div>
                <div class="stat-value" data-count="<?= $stats['u'] ?>"><?= $stats['u'] ?></div>
            </div>
            <div class="stat-card" style="text-align:center;">
                <div class="stat-label">Réservations</div>
                <div class="stat-value" data-count="<?= $rStats['r'] ?>"><?= $rStats['r'] ?></div>
            </div>
            <div class="stat-card" style="text-align:center;">
                <div class="stat-label">Commandes</div>
                <div class="stat-value" data-count="<?= $cStats['c'] ?>"><?= $cStats['c'] ?></div>
            </div>
            <div class="stat-card" style="text-align:center;">
                <div class="stat-label">Services actifs</div>
                <div class="stat-value" data-count="<?= $sStats['s'] ?>"><?= $sStats['s'] ?></div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
