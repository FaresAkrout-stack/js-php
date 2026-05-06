<?php
$pageTitle = 'Mes Réservations';
require_once __DIR__ . '/../includes/config.php';
if (!isLoggedIn()) { flashMessage('error', 'Connexion requise.'); redirect(SITE_URL . '/pages/login.php'); }

$db = getDB();

// Annuler une réservation
if (isset($_GET['annuler']) && is_numeric($_GET['annuler'])) {
    $stmt = $db->prepare("UPDATE reservations SET statut='annule' WHERE id=? AND user_id=?");
    $stmt->execute([(int)$_GET['annuler'], $_SESSION['user_id']]);
    flashMessage('info', 'Réservation annulée.');
    redirect(SITE_URL . '/pages/reservations.php');
}

$reservations = $db->prepare("
    SELECT r.*, s.nom as service_nom, s.prix
    FROM reservations r
    JOIN services s ON s.id = r.service_id
    WHERE r.user_id = ?
    ORDER BY r.date_reservation DESC
");
$reservations->execute([$_SESSION['user_id']]);
$reservations = $reservations->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <h1>Mes Réservations</h1>
            <p>Suivi de toutes vos réservations de services.</p>
        </div>
        <a href="services.php" class="btn btn-gold btn-sm">+ Nouvelle réservation</a>
    </div>
</div>

<section class="section">
    <div class="section-container">
        <?php if (empty($reservations)): ?>
            <div style="text-align:center; padding:4rem; color:var(--white-dim);">
                <div style="font-size:3rem; margin-bottom:1rem;">📅</div>
                <p style="margin-bottom:1.5rem;">Vous n'avez pas encore de réservations.</p>
                <a href="services.php" class="btn btn-gold">Réserver un service</a>
            </div>
        <?php else: ?>
            <div class="table-wrapper" style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); overflow:hidden;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $r): ?>
                        <tr>
                            <td style="color:var(--white-dim);">#<?= $r['id'] ?></td>
                            <td><strong><?= sanitize($r['service_nom']) ?></strong></td>
                            <td><?= date('d/m/Y', strtotime($r['date_reservation'])) ?></td>
                            <td><?= substr($r['heure'], 0, 5) ?></td>
                            <td style="color:var(--gold);"><?= number_format($r['prix'], 0) ?> DT</td>
                            <td>
                                <?php
                                $badges = ['en_attente'=>'badge-gold', 'confirme'=>'badge-green', 'annule'=>'badge-red'];
                                $labels = ['en_attente'=>'En attente', 'confirme'=>'Confirmé', 'annule'=>'Annulé'];
                                $cls = $badges[$r['statut']] ?? 'badge-gray';
                                ?>
                                <span class="badge <?= $cls ?>"><?= $labels[$r['statut']] ?? $r['statut'] ?></span>
                            </td>
                            <td>
                                <?php if ($r['statut'] === 'en_attente'): ?>
                                    <a href="reservations.php?annuler=<?= $r['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       data-confirm="Annuler cette réservation ?">Annuler</a>
                                <?php else: ?>
                                    <span style="color:var(--white-dim); font-size:0.8rem;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
