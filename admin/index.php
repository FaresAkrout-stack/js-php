<?php
$pageTitle = 'Administration';
require_once __DIR__ . '/../includes/config.php';
if (!isAdmin()) { flashMessage('error', 'Accès refusé.'); redirect(SITE_URL . '/index.php'); }

$db = getDB();
$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalServices = $db->query("SELECT COUNT(*) FROM services")->fetchColumn();
$totalReservations = $db->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$totalCommandes = $db->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
$revenusTotal = $db->query("SELECT COALESCE(SUM(total),0) FROM commandes WHERE statut='payee'")->fetchColumn();
$revenusPending = $db->query("SELECT COALESCE(SUM(total),0) FROM commandes WHERE statut='en_attente'")->fetchColumn();

// Dernières réservations
$lastRes = $db->query("
    SELECT r.*, u.nom, u.prenom, s.nom as service_nom
    FROM reservations r
    JOIN users u ON u.id = r.user_id
    JOIN services s ON s.id = r.service_id
    ORDER BY r.created_at DESC LIMIT 5
")->fetchAll();

// Dernières commandes
$lastCmd = $db->query("
    SELECT c.*, u.nom, u.prenom, s.nom as service_nom
    FROM commandes c
    JOIN users u ON u.id = c.user_id
    JOIN services s ON s.id = c.service_id
    ORDER BY c.created_at DESC LIMIT 5
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <h3>Administration</h3>
        <a href="index.php" class="active">📊 Tableau de bord</a>
        <a href="clients.php">👥 Clients</a>
        <a href="services.php">🛠️ Services</a>
        <a href="reservations.php">📅 Réservations</a>
        <a href="commandes.php">🛒 Commandes</a>
        <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid rgba(255,255,255,0.08);">
            <a href="<?= SITE_URL ?>/index.php">← Site public</a>
        </div>
    </aside>

    <!-- Main -->
    <div class="admin-main">
        <div style="margin-bottom:2rem;">
            <h1 style="font-family:'Syne',sans-serif; font-size:1.8rem; font-weight:800;">Tableau de bord</h1>
            <p style="color:var(--white-dim);">Vue d'ensemble de la plateforme</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Clients inscrits</div>
                <div class="stat-value" data-count="<?= $totalUsers ?>"><?= $totalUsers ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Services actifs</div>
                <div class="stat-value" data-count="<?= $totalServices ?>"><?= $totalServices ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Réservations</div>
                <div class="stat-value" data-count="<?= $totalReservations ?>"><?= $totalReservations ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Commandes</div>
                <div class="stat-value" data-count="<?= $totalCommandes ?>"><?= $totalCommandes ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Revenus (payées)</div>
                <div class="stat-value"><?= number_format($revenusTotal, 0) ?> <span style="font-size:1rem;">DT</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">En attente</div>
                <div class="stat-value"><?= number_format($revenusPending, 0) ?> <span style="font-size:1rem;">DT</span></div>
            </div>
        </div>

        <!-- 2-column layout -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

            <!-- Dernières réservations -->
            <div style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); overflow:hidden;">
                <div style="padding:1.25rem 1.5rem; border-bottom:1px solid rgba(255,255,255,0.06); display:flex; justify-content:space-between; align-items:center;">
                    <h3 style="font-family:'Syne',sans-serif; font-size:0.95rem; font-weight:700;">Dernières réservations</h3>
                    <a href="reservations.php" class="btn btn-outline btn-sm">Voir tout</a>
                </div>
                <table>
                    <thead><tr><th>Client</th><th>Service</th><th>Statut</th></tr></thead>
                    <tbody>
                    <?php foreach ($lastRes as $r): ?>
                    <tr>
                        <td><?= sanitize($r['prenom'].' '.$r['nom']) ?></td>
                        <td style="font-size:0.8rem; color:var(--white-dim);"><?= sanitize($r['service_nom']) ?></td>
                        <td><span class="badge <?= $r['statut']==='confirme'?'badge-green':($r['statut']==='annule'?'badge-red':'badge-gold') ?>"><?= $r['statut'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($lastRes)): ?><tr><td colspan="3" style="text-align:center; color:var(--white-dim); padding:2rem;">Aucune réservation</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Dernières commandes -->
            <div style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); overflow:hidden;">
                <div style="padding:1.25rem 1.5rem; border-bottom:1px solid rgba(255,255,255,0.06); display:flex; justify-content:space-between; align-items:center;">
                    <h3 style="font-family:'Syne',sans-serif; font-size:0.95rem; font-weight:700;">Dernières commandes</h3>
                    <a href="commandes.php" class="btn btn-outline btn-sm">Voir tout</a>
                </div>
                <table>
                    <thead><tr><th>Client</th><th>Total</th><th>Statut</th></tr></thead>
                    <tbody>
                    <?php foreach ($lastCmd as $c): ?>
                    <tr>
                        <td><?= sanitize($c['prenom'].' '.$c['nom']) ?></td>
                        <td style="color:var(--gold); font-weight:600;"><?= number_format($c['total'],0) ?> DT</td>
                        <td><span class="badge <?= $c['statut']==='payee'?'badge-green':($c['statut']==='annulee'?'badge-red':'badge-gold') ?>"><?= $c['statut'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($lastCmd)): ?><tr><td colspan="3" style="text-align:center; color:var(--white-dim); padding:2rem;">Aucune commande</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
