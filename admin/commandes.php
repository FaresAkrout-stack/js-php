<?php
$pageTitle = 'Gestion Commandes';
require_once __DIR__ . '/../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/index.php');

$db = getDB();

// Changer statut
if (isset($_GET['statut']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $valid = ['en_attente','payee','annulee'];
    if (in_array($_GET['statut'], $valid)) {
        $db->prepare("UPDATE commandes SET statut=? WHERE id=?")->execute([$_GET['statut'], (int)$_GET['id']]);
        flashMessage('success', 'Statut mis à jour.');
    }
    redirect(SITE_URL . '/admin/commandes.php');
}

$commandes = $db->query("
    SELECT c.*, u.nom, u.prenom, u.email, s.nom as service_nom
    FROM commandes c
    JOIN users u ON u.id = c.user_id
    JOIN services s ON s.id = c.service_id
    ORDER BY c.created_at DESC
")->fetchAll();

// Stats
$statsParService = $db->query("
    SELECT s.nom, COUNT(c.id) as nb, SUM(c.total) as total
    FROM commandes c JOIN services s ON s.id=c.service_id
    WHERE c.statut='payee'
    GROUP BY s.id ORDER BY total DESC LIMIT 5
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3>Administration</h3>
        <a href="index.php">📊 Tableau de bord</a>
        <a href="clients.php">👥 Clients</a>
        <a href="services.php">🛠️ Services</a>
        <a href="reservations.php">📅 Réservations</a>
        <a href="commandes.php" class="active">🛒 Commandes</a>
        <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid rgba(255,255,255,0.08);">
            <a href="<?= SITE_URL ?>/index.php">← Site public</a>
        </div>
    </aside>
    <div class="admin-main">
        <div style="margin-bottom:1.5rem;">
            <h1 style="font-family:'Syne',sans-serif; font-size:1.8rem; font-weight:800;">Commandes</h1>
            <p style="color:var(--white-dim);"><?= count($commandes) ?> commande(s) au total</p>
        </div>

        <!-- Statistiques par service -->
        <?php if (!empty($statsParService)): ?>
        <div style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:1.5rem; margin-bottom:2rem;">
            <h3 style="font-family:'Syne',sans-serif; font-weight:700; margin-bottom:1.25rem;">📈 Top services (revenus)</h3>
            <div style="display:flex; flex-direction:column; gap:0.75rem;">
                <?php
                $maxTotal = max(array_column($statsParService, 'total'));
                foreach ($statsParService as $stat):
                    $pct = $maxTotal > 0 ? ($stat['total'] / $maxTotal * 100) : 0;
                ?>
                <div>
                    <div style="display:flex; justify-content:space-between; font-size:0.85rem; margin-bottom:0.3rem;">
                        <span><?= sanitize($stat['nom']) ?> <span style="color:var(--white-dim);">(<?= $stat['nb'] ?> cmd)</span></span>
                        <span style="color:var(--gold); font-weight:600;"><?= number_format($stat['total'],0) ?> DT</span>
                    </div>
                    <div style="height:6px; background:rgba(255,255,255,0.08); border-radius:3px; overflow:hidden;">
                        <div style="height:100%; width:<?= $pct ?>%; background:var(--gold); border-radius:3px; transition:width 1s ease;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="table-wrapper" style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); overflow:hidden;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Service</th>
                        <th>Qté</th>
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
                        <td>
                            <strong><?= sanitize($c['prenom'].' '.$c['nom']) ?></strong>
                            <div style="font-size:0.75rem; color:var(--white-dim);"><?= sanitize($c['email']) ?></div>
                        </td>
                        <td><?= sanitize($c['service_nom']) ?></td>
                        <td><?= $c['quantite'] ?></td>
                        <td style="color:var(--gold); font-weight:700;"><?= number_format($c['total'],2) ?> DT</td>
                        <td style="font-size:0.85rem;"><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                        <td>
                            <?php
                            $badges = ['en_attente'=>'badge-gold','payee'=>'badge-green','annulee'=>'badge-red'];
                            $labels = ['en_attente'=>'En attente','payee'=>'Payée','annulee'=>'Annulée'];
                            ?>
                            <span class="badge <?= $badges[$c['statut']] ?>"><?= $labels[$c['statut']] ?></span>
                        </td>
                        <td style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                            <?php if ($c['statut'] === 'en_attente'): ?>
                                <a href="commandes.php?id=<?= $c['id'] ?>&statut=payee" class="btn btn-sm" style="background:rgba(76,175,116,0.2);color:var(--green);border:1px solid var(--green);">Payée</a>
                                <a href="commandes.php?id=<?= $c['id'] ?>&statut=annulee" class="btn btn-danger btn-sm" data-confirm="Annuler cette commande ?">✗</a>
                            <?php else: ?>
                                <span style="font-size:0.8rem; color:var(--white-dim);">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($commandes)): ?>
                        <tr><td colspan="8" style="text-align:center; padding:3rem; color:var(--white-dim);">Aucune commande</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
