<?php
$pageTitle = 'Connexion';
require_once __DIR__ . '/../includes/config.php';

if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $pass  = $_POST['password'] ?? '';

    if (empty($email) || empty($pass)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['role']     = $user['role'];
            flashMessage('success', 'Bienvenue, ' . $user['prenom'] . ' !');
            redirect($user['role'] === 'admin' ? SITE_URL . '/admin/index.php' : SITE_URL . '/index.php');
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    }
}
require_once __DIR__ . '/../includes/header.php';
?>

<div class="form-page">
    <div class="form-box">
        <h1>Connexion</h1>
        <p>Accédez à votre espace personnel.</p>

        <?php if ($error): ?>
            <div class="flash flash-error" style="margin-bottom:1.25rem;"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="votre@email.com" required autofocus>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="Votre mot de passe" required>
            </div>
            <button type="submit" class="btn btn-gold btn-full" style="margin-top:0.5rem;">Se connecter</button>
        </form>

        <div style="margin-top:1.5rem; padding:1rem; background:rgba(201,168,76,0.08); border:1px solid rgba(201,168,76,0.2); border-radius:6px; font-size:0.8rem; color:var(--white-dim);">
            <strong style="color:var(--gold);">Compte démo admin :</strong><br>
            Email : admin@projet.com<br>
            Mot de passe : password
        </div>

        <div class="form-link">Pas encore de compte ? <a href="register.php">S'inscrire</a></div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
