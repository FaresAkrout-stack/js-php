<?php
$pageTitle = 'Mes Commandes';
require_once __DIR__ . '/../includes/config.php';
if (!isLoggedIn()) { flashMessage('error', 'Connexion requise.'); redirect(SITE_URL . '/pages/login.php'); }

$db = getDB();

if (isset($_GET['annuler']) && is_numeric($_GET['annuler'])) {
    $stmt = $db->prepare("UPDATE commandes SET statut='annulee' WHERE id=? AND user_id=?");
    $stmt->execute([(int)$_GET['annuler'], $_SESSION['user_id']]);
    flashMessage('info', 'Commande annulée.');
    redirect(SITE_URL . '/pages/commandes.php');
}

$commandes = $db->prepare("
    SELECT c.*, s.nom as service_nom
    FROM commandes c
    JOIN services s ON s.id = c.service_id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
");
$commandes->execute([$_SESSION['user_id']]);
$commandes = $commandes->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <h1>Mes Commandes</h1>
            <p>Historique de toutes vos commandes.</p>
        </div>
        <a href="services.php" class="btn btn-gold btn-sm">+ Nouvelle commande</a>
    </div>
</div>

<section class="section">
    <div class="section-container">
        <?php if (empty($commandes)): ?>
            <div style="text-align:center; padding:4rem; color:var(--white-dim);">
                <div style="font-size:3rem; margin-bottom:1rem;">🛒</div>
                <p style="margin-bottom:1.5rem;">Aucune commande pour le moment.</p>
                <a href="services.php" class="btn btn-gold">Commander un service</a>
            </div>
        <?php else: ?>
            <div class="table-wrapper" style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); overflow:hidden;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service</th>
                            <th>Quantité</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $c): ?>
                        <tr>
                            <td style="color:var(--white-dim);">#<?= $c['id'] ?></td>
                            <td><strong><?= sanitize($c['service_nom']) ?></strong></td>
                            <td><?= $c['quantite'] ?></td>
                            <td style="color:var(--gold); font-weight:600;"><?= number_format($c['total'], 2) ?> DT</td>
                            <td><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></td>
                            <td>
                                <?php
                                $badges = ['en_attente'=>'badge-gold','payee'=>'badge-green','annulee'=>'badge-red'];
                                $labels = ['en_attente'=>'En attente','payee'=>'Payée','annulee'=>'Annulée'];
                                ?>
                                <span class="badge <?= $badges[$c['statut']] ?? 'badge-gray' ?>"><?= $labels[$c['statut']] ?? $c['statut'] ?></span>
                            </td>
                            <td>
                                <?php if ($c['statut'] === 'en_attente'): ?>
                                    <a href="commandes.php?annuler=<?= $c['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       data-confirm="Annuler cette commande ?">Annuler</a>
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
