<?php
$pageTitle = 'Gestion Clients';
require_once __DIR__ . '/../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/index.php');

$db = getDB();

// Supprimer un client
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== (int)$_SESSION['user_id']) {
        $db->prepare("DELETE FROM users WHERE id=? AND role='user'")->execute([$id]);
        flashMessage('success', 'Client supprimé.');
    }
    redirect(SITE_URL . '/admin/clients.php');
}

$clients = $db->query("
    SELECT u.*,
        (SELECT COUNT(*) FROM reservations r WHERE r.user_id=u.id) as nb_res,
        (SELECT COUNT(*) FROM commandes c WHERE c.user_id=u.id) as nb_cmd
    FROM users u WHERE u.role='user'
    ORDER BY u.created_at DESC
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3>Administration</h3>
        <a href="index.php">📊 Tableau de bord</a>
        <a href="clients.php" class="active">👥 Clients</a>
        <a href="services.php">🛠️ Services</a>
        <a href="reservations.php">📅 Réservations</a>
        <a href="commandes.php">🛒 Commandes</a>
        <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid rgba(255,255,255,0.08);">
            <a href="<?= SITE_URL ?>/index.php">← Site public</a>
        </div>
    </aside>
    <div class="admin-main">
        <div style="margin-bottom:2rem; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h1 style="font-family:'Syne',sans-serif; font-size:1.8rem; font-weight:800;">Clients</h1>
                <p style="color:var(--white-dim);"><?= count($clients) ?> client(s) inscrit(s)</p>
            </div>
        </div>

        <div class="table-wrapper" style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); overflow:hidden;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom complet</th>
                        <th>Email</th>
                        <th>Réservations</th>
                        <th>Commandes</th>
                        <th>Inscrit le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $c): ?>
                    <tr>
                        <td style="color:var(--white-dim);"><?= $c['id'] ?></td>
                        <td><strong><?= sanitize($c['prenom'].' '.$c['nom']) ?></strong></td>
                        <td style="color:var(--white-dim);"><?= sanitize($c['email']) ?></td>
                        <td><span class="badge badge-gold"><?= $c['nb_res'] ?></span></td>
                        <td><span class="badge badge-gray"><?= $c['nb_cmd'] ?></span></td>
                        <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                        <td>
                            <a href="clients.php?delete=<?= $c['id'] ?>"
                               class="btn btn-danger btn-sm"
                               data-confirm="Supprimer ce client et toutes ses données ?">Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($clients)): ?>
                        <tr><td colspan="7" style="text-align:center; padding:3rem; color:var(--white-dim);">Aucun client</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
