<?php
$pageTitle = "S'inscrire";
require_once __DIR__ . '/../includes/config.php';

if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom    = sanitize($_POST['nom'] ?? '');
    $prenom = sanitize($_POST['prenom'] ?? '');
    $email  = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $pass   = $_POST['password'] ?? '';
    $pass2  = $_POST['password2'] ?? '';

    if (empty($nom))    $errors['nom'] = 'Nom requis';
    if (empty($prenom)) $errors['prenom'] = 'Prénom requis';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email invalide';
    if (strlen($pass) < 6) $errors['password'] = 'Mot de passe : 6 caractères min';
    if ($pass !== $pass2) $errors['password2'] = 'Mots de passe différents';

    if (empty($errors)) {
        $db = getDB();
        $check = $db->prepare("SELECT id FROM users WHERE email=?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors['email'] = 'Cet email est déjà utilisé';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (nom,prenom,email,password) VALUES (?,?,?,?)");
            $stmt->execute([$nom, $prenom, $email, $hash]);
            flashMessage('success', 'Compte créé ! Vous pouvez vous connecter.');
            redirect(SITE_URL . '/pages/login.php');
        }
    }
}
require_once __DIR__ . '/../includes/header.php';
?>

<div class="form-page">
    <div class="form-box">
        <h1>Créer un compte</h1>
        <p>Rejoignez ServicePro et accédez à tous nos services.</p>

        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="nom" value="<?= isset($nom) ? $nom : '' ?>" placeholder="Dupont" required>
                    <?php if (!empty($errors['nom'])): ?><div class="error-msg"><?= $errors['nom'] ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="prenom" value="<?= isset($prenom) ? $prenom : '' ?>" placeholder="Jean" required>
                    <?php if (!empty($errors['prenom'])): ?><div class="error-msg"><?= $errors['prenom'] ?></div><?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= isset($email) ? $email : '' ?>" placeholder="jean@email.com" required>
                <?php if (!empty($errors['email'])): ?><div class="error-msg"><?= $errors['email'] ?></div><?php endif; ?>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="Minimum 6 caractères" required>
                <?php if (!empty($errors['password'])): ?><div class="error-msg"><?= $errors['password'] ?></div><?php endif; ?>
            </div>
            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password2" placeholder="Répétez le mot de passe" required>
                <?php if (!empty($errors['password2'])): ?><div class="error-msg"><?= $errors['password2'] ?></div><?php endif; ?>
            </div>
            <button type="submit" class="btn btn-gold btn-full" style="margin-top:0.5rem;">Créer mon compte</button>
        </form>
        <div class="form-link">Déjà un compte ? <a href="login.php">Se connecter</a></div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
