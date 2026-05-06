<?php
$pageTitle = 'Mon Compte';
require_once __DIR__ . '/../includes/config.php';
if (!isLoggedIn()) { flashMessage('error', 'Connexion requise.'); redirect(SITE_URL . '/pages/login.php'); }

$db = getDB();
$user = $db->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$_SESSION['user_id']]);
$user = $user->fetch();

// Mise à jour profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nom    = sanitize($_POST['nom'] ?? '');
    $prenom = sanitize($_POST['prenom'] ?? '');
    $email  = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    if ($nom && $prenom && $email) {
        $stmt = $db->prepare("UPDATE users SET nom=?, prenom=?, email=? WHERE id=?");
        $stmt->execute([$nom, $prenom, $email, $_SESSION['user_id']]);
        flashMessage('success', 'Profil mis à jour !');
        redirect(SITE_URL . '/pages/compte.php');
    }
}

// Changement mot de passe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {
    $old  = $_POST['old_password'] ?? '';
    $new  = $_POST['new_password'] ?? '';
    $new2 = $_POST['new_password2'] ?? '';
    if (password_verify($old, $user['password'])) {
        if (strlen($new) >= 6 && $new === $new2) {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $db->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $_SESSION['user_id']]);
            flashMessage('success', 'Mot de passe modifié !');
            redirect(SITE_URL . '/pages/compte.php');
        } else {
            flashMessage('error', 'Nouveau mot de passe invalide ou différent.');
        }
    } else {
        flashMessage('error', 'Ancien mot de passe incorrect.');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <h1>Mon Compte</h1>
            <p>Gérez vos informations personnelles et votre sécurité.</p>
        </div>
    </div>
</div>

<section class="section">
    <div class="section-container">
        <div class="profile-grid">

            <!-- Infos profil -->
            <div class="profile-card">
                <h3>✦ Informations personnelles</h3>
                <form method="POST">
                    <input type="hidden" name="update_profile" value="1">
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="nom" value="<?= sanitize($user['nom']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="<?= sanitize($user['prenom']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= sanitize($user['email']) ?>" required>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Rôle</span>
                        <span class="badge <?= $user['role'] === 'admin' ? 'badge-gold' : 'badge-gray' ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Membre depuis</span>
                        <span><?= date('d/m/Y', strtotime($user['created_at'])) ?></span>
                    </div>
                    <button type="submit" class="btn btn-gold btn-sm" style="margin-top:1.25rem;">Enregistrer</button>
                </form>
            </div>

            <!-- Sécurité -->
            <div class="profile-card">
                <h3>🔐 Changer le mot de passe</h3>
                <form method="POST">
                    <input type="hidden" name="update_password" value="1">
                    <div class="form-group">
                        <label>Ancien mot de passe</label>
                        <input type="password" name="old_password" required>
                    </div>
                    <div class="form-group">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="new_password" placeholder="Minimum 6 caractères" required>
                    </div>
                    <div class="form-group">
                        <label>Confirmer</label>
                        <input type="password" name="new_password2" required>
                    </div>
                    <button type="submit" class="btn btn-outline btn-sm">Modifier</button>
                </form>
            </div>
        </div>

        <!-- Mes stats rapides -->
        <?php
        $nbRes = $db->prepare("SELECT COUNT(*) FROM reservations WHERE user_id=?"); $nbRes->execute([$_SESSION['user_id']]); $nbRes = $nbRes->fetchColumn();
        $nbCmd = $db->prepare("SELECT COUNT(*) FROM commandes WHERE user_id=?"); $nbCmd->execute([$_SESSION['user_id']]); $nbCmd = $nbCmd->fetchColumn();
        $totalDepense = $db->prepare("SELECT SUM(total) FROM commandes WHERE user_id=? AND statut='payee'"); $totalDepense->execute([$_SESSION['user_id']]); $totalDepense = $totalDepense->fetchColumn() ?? 0;
        ?>
        <div class="stats-grid" style="margin-top:2rem;">
            <div class="stat-card">
                <div class="stat-label">Mes réservations</div>
                <div class="stat-value" data-count="<?= $nbRes ?>"><?= $nbRes ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Mes commandes</div>
                <div class="stat-value" data-count="<?= $nbCmd ?>"><?= $nbCmd ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total dépensé</div>
                <div class="stat-value"><?= number_format($totalDepense, 0) ?> <span style="font-size:1rem;">DT</span></div>
            </div>
        </div>

        <div style="margin-top:1.5rem; display:flex; gap:1rem; flex-wrap:wrap;">
            <a href="reservations.php" class="btn btn-outline">📅 Mes réservations</a>
            <a href="commandes.php" class="btn btn-outline">🛒 Mes commandes</a>
            <a href="services.php" class="btn btn-gold">Voir les services</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
