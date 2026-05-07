<?php
$pageTitle = 'Gestion Services';
require_once __DIR__ . '/../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/index.php');

$db = getDB();
$errors = [];

// Ajouter / Modifier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom  = sanitize($_POST['nom'] ?? '');
    $desc = sanitize($_POST['description'] ?? '');
    $prix = (float)($_POST['prix'] ?? 0);
    $dispo = isset($_POST['disponible']) ? 1 : 0;
    $id_edit = (int)($_POST['id_edit'] ?? 0);

    if (empty($nom)) $errors[] = 'Nom du service requis';
    if ($prix <= 0)  $errors[] = 'Prix invalide';

    // Upload image
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $dir = __DIR__ . '/../public/img/uploads/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $imageName = uniqid('svc_', true) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $dir . $imageName);
        } else {
            $errors[] = 'Format image invalide (jpg/png/gif/webp)';
        }
    }

    if (empty($errors)) {
        if ($id_edit > 0) {
            $sql = "UPDATE services SET nom=?, description=?, prix=?, disponible=?" . ($imageName ? ", image=?" : "") . " WHERE id=?";
            $params = $imageName ? [$nom,$desc,$prix,$dispo,$imageName,$id_edit] : [$nom,$desc,$prix,$dispo,$id_edit];
        } else {
            $sql = "INSERT INTO services (nom, description, prix, image, disponible) VALUES (?,?,?,?,?)";
            $params = [$nom,$desc,$prix,$imageName,$dispo];
        }
        $db->prepare($sql)->execute($params);
        flashMessage('success', $id_edit ? 'Service mis à jour.' : 'Service ajouté !');
        redirect(SITE_URL . '/admin/services.php');
    }
}

// Supprimer
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->prepare("DELETE FROM services WHERE id=?")->execute([(int)$_GET['delete']]);
    flashMessage('success', 'Service supprimé.');
    redirect(SITE_URL . '/admin/services.php');
}

// Toggle dispo
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $db->prepare("UPDATE services SET disponible = NOT disponible WHERE id=?")->execute([(int)$_GET['toggle']]);
    redirect(SITE_URL . '/admin/services.php');
}

// Edit mode
$editService = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $s = $db->prepare("SELECT * FROM services WHERE id=?");
    $s->execute([(int)$_GET['edit']]);
    $editService = $s->fetch();
}

$services = $db->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3>Administration</h3>
        <a href="index.php">📊 Tableau de bord</a>
        <a href="clients.php">👥 Clients</a>
        <a href="services.php" class="active">🛠️ Services</a>
        <a href="reservations.php">📅 Réservations</a>
        <a href="commandes.php">🛒 Commandes</a>
        <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid rgba(255,255,255,0.08);">
            <a href="<?= SITE_URL ?>/index.php">← Site public</a>
        </div>
    </aside>
    <div class="admin-main">
        <div style="display:grid; grid-template-columns:1fr 360px; gap:2rem; align-items:start;">

            <!-- Liste services -->
            <div>
                <div style="margin-bottom:1.5rem;">
                    <h1 style="font-family:'Syne',sans-serif; font-size:1.8rem; font-weight:800;">Services</h1>
                    <p style="color:var(--white-dim);"><?= count($services) ?> service(s)</p>
                </div>
                <div class="table-wrapper" style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); overflow:hidden;">
                    <table>
                        <thead><tr><th>Nom</th><th>Prix</th><th>Dispo</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($services as $s): ?>
                            <tr>
                                <td>
                                    <strong><?= sanitize($s['nom']) ?></strong>
                                    <?php if ($s['image']): ?>
                                        <span style="font-size:0.75rem; color:var(--gold);"> 📷</span>
                                    <?php endif; ?>
                                    <div style="font-size:0.8rem; color:var(--white-dim); max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= sanitize($s['description']) ?></div>
                                </td>
                                <td style="color:var(--gold); font-weight:600;"><?= number_format($s['prix'],0) ?> DT</td>
                                <td>
                                    <a href="services.php?toggle=<?= $s['id'] ?>">
                                        <span class="badge <?= $s['disponible'] ? 'badge-green' : 'badge-red' ?>">
                                            <?= $s['disponible'] ? 'Actif' : 'Inactif' ?>
                                        </span>
                                    </a>
                                </td>
                                <td style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                                    <a href="services.php?edit=<?= $s['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
                                    <a href="services.php?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Supprimer ce service ?">🗑</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Formulaire ajout/edit -->
            <div style="background:var(--dark-2); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:1.5rem; position:sticky; top:80px;">
                <h3 style="font-family:'Syne',sans-serif; font-weight:700; margin-bottom:1.25rem;">
                    <?= $editService ? '✏️ Modifier le service' : '+ Ajouter un service' ?>
                </h3>
                <?php foreach ($errors as $e): ?>
                    <div class="flash flash-error" style="margin-bottom:1rem;"><?= $e ?></div>
                <?php endforeach; ?>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_edit" value="<?= $editService['id'] ?? 0 ?>">
                    <div class="form-group">
                        <label>Nom du service *</label>
                        <input type="text" name="nom" value="<?= $editService ? sanitize($editService['nom']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3"><?= $editService ? sanitize($editService['description']) : '' ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Prix (DT) *</label>
                        <input type="number" name="prix" step="0.01" min="0" value="<?= $editService ? $editService['prix'] : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Image (upload)</label>
                        <input type="file" name="image" accept="image/*" style="color:var(--white-dim);">
                        <?php if ($editService && $editService['image']): ?>
                            <div style="font-size:0.8rem; color:var(--gold); margin-top:0.3rem;">Image actuelle : <?= sanitize($editService['image']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group" style="display:flex; align-items:center; gap:0.5rem;">
                        <input type="checkbox" name="disponible" id="dispo" <?= (!$editService || $editService['disponible']) ? 'checked' : '' ?>>
                        <label for="dispo" style="margin:0;">Disponible</label>
                    </div>
                    <div style="display:flex; gap:0.75rem; margin-top:0.5rem;">
                        <button type="submit" class="btn btn-gold btn-sm"><?= $editService ? 'Mettre à jour' : 'Ajouter' ?></button>
                        <?php if ($editService): ?>
                            <a href="services.php" class="btn btn-outline btn-sm">Annuler</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
