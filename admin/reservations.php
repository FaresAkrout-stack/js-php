<?php
$pageTitle = 'Gestion Réservations';
require_once __DIR__ . '/../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/index.php');

$db = getDB();

// Changer statut
if (isset($_GET['statut']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $valid = ['en_attente','confirme','annule'];
    if (in_array($_GET['statut'], $valid)) {
        $db->prepare("UPDATE reservations SET statut=? WHERE id=?")->execute([$_GET['statut'], (int)$_GET['id']]);
        flashMessage('success', 'Statut mis à jour.');
    }
    redirect(SITE_URL . '/admin/reservations.php');
}

$reservations = $db->query("
    SELECT r.*, u.nom, u.prenom, u.email, s.nom as service_nom, s.prix
    FROM reservations r
    JOIN users u ON u.id = r.user_id
    JOIN services s ON s.id = r.service_id
    ORDER BY r.date_reservation DESC
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3>Administration</h3>
        <a href="index.php">📊 Tableau de bord</a>
        <a href="clients.php">👥 Clients</a>
        <a href="services.php">🛠️ Services</a>
        <a href="reservations.php" class="active">📅 Réservations</a>
        <a href="commandes.php">🛒 Commandes</a>
        <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid rgba(255,255,255,0.08);">
            <a href="<?= SITE_URL ?>/index.php">← Site public</a>
        </div>
    </aside>
    <div class="admin-main">
        <div style="margin-bottom:1.5rem;">
            <h1 style="font-family:'Syne',sans-serif; font-size:1.8rem; font-weight:800;">Réservations</h1>
            <p style="color:var(--white-dim);"><?= count($reservations) ?> réservation(s) au total</p>
        </div>

        <div class="table-wrapper" style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); overflow:hidden;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td style="color:var(--white-dim);">#<?= $r['id'] ?></td>
                        <td>
                            <strong><?= sanitize($r['prenom'].' '.$r['nom']) ?></strong>
                            <div style="font-size:0.8rem; color:var(--white-dim);"><?= sanitize($r['email']) ?></div>
                        </td>
                        <td><?= sanitize($r['service_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_reservation'])) ?></td>
                        <td><?= substr($r['heure'],0,5) ?></td>
                        <td>
                            <?php
                            $badges = ['en_attente'=>'badge-gold','confirme'=>'badge-green','annule'=>'badge-red'];
                            $labels = ['en_attente'=>'En attente','confirme'=>'Confirmé','annule'=>'Annulé'];
                            ?>
                            <span class="badge <?= $badges[$r['statut']] ?>"><?= $labels[$r['statut']] ?></span>
                        </td>
                        <td style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                            <?php if ($r['statut'] !== 'confirme'): ?>
                                <a href="reservations.php?id=<?= $r['id'] ?>&statut=confirme" class="btn btn-sm" style="background:rgba(76,175,116,0.2);color:var(--green);border:1px solid var(--green);">✓</a>
                            <?php endif; ?>
                            <?php if ($r['statut'] !== 'annule'): ?>
                                <a href="reservations.php?id=<?= $r['id'] ?>&statut=annule" class="btn btn-danger btn-sm" data-confirm="Annuler cette réservation ?">✗</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($reservations)): ?>
                        <tr><td colspan="7" style="text-align:center; padding:3rem; color:var(--white-dim);">Aucune réservation</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
