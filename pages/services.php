<?php
$pageTitle = 'Services';
require_once __DIR__ . '/../includes/config.php';
$db = getDB();

// Réservation AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reserver') {
    header('Content-Type: application/json');
    if (!isLoggedIn()) { echo json_encode(['success'=>false,'message'=>'Connexion requise']); exit(); }
    $sid   = (int)($_POST['service_id'] ?? 0);
    $date  = sanitize($_POST['date_reservation'] ?? '');
    $heure = sanitize($_POST['heure'] ?? '');
    if (!$sid || !$date || !$heure) { echo json_encode(['success'=>false,'message'=>'Tous les champs sont requis']); exit(); }
    $stmt = $db->prepare("INSERT INTO reservations (user_id, service_id, date_reservation, heure) VALUES (?,?,?,?)");
    $stmt->execute([$_SESSION['user_id'], $sid, $date, $heure]);
    echo json_encode(['success'=>true,'message'=>'Réservation confirmée !']); exit();
}

// Commande AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'commander') {
    header('Content-Type: application/json');
    if (!isLoggedIn()) { echo json_encode(['success'=>false,'message'=>'Connexion requise']); exit(); }
    $sid = (int)($_POST['service_id'] ?? 0);
    $qty = max(1, (int)($_POST['quantite'] ?? 1));
    $service = $db->prepare("SELECT prix FROM services WHERE id=?");
    $service->execute([$sid]);
    $s = $service->fetch();
    if (!$s) { echo json_encode(['success'=>false,'message'=>'Service introuvable']); exit(); }
    $total = $s['prix'] * $qty;
    $stmt = $db->prepare("INSERT INTO commandes (user_id, service_id, quantite, total) VALUES (?,?,?,?)");
    $stmt->execute([$_SESSION['user_id'], $sid, $qty, $total]);
    echo json_encode(['success'=>true,'message'=>"Commande passée ! Total : {$total} DT"]); exit();
}

$services = $db->query("SELECT * FROM services WHERE disponible=1")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <h1>Nos Services</h1>
            <p>Réservez un créneau ou passez une commande directement.</p>
        </div>
    </div>
</div>

<section class="section">
    <div class="section-container">
        <div class="cards-grid">
            <?php foreach ($services as $s): ?>
            <div class="card">
                <div class="card-icon">
                    <?php $icons = ['💻','🎨','⚙️','📱','🔧','📚','🌐','🔐']; echo $icons[$s['id'] % count($icons)]; ?>
                </div>
                <h3><?= sanitize($s['nom']) ?></h3>
                <p><?= sanitize($s['description']) ?></p>
                <div class="card-price"><?= number_format($s['prix'], 0) ?> <span>DT / prestation</span></div>
                <div class="card-actions">
                    <?php if (isLoggedIn()): ?>
                        <button class="btn btn-gold btn-sm btn-reserve" data-service-id="<?= $s['id'] ?>" data-service-nom="<?= sanitize($s['nom']) ?>">📅 Réserver</button>
                        <button class="btn btn-outline btn-sm btn-order" data-service-id="<?= $s['id'] ?>" data-service-nom="<?= sanitize($s['nom']) ?>" data-prix="<?= $s['prix'] ?>">🛒 Commander</button>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline btn-sm">Connexion requise</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (isLoggedIn()): ?>
<!-- Modal Réservation -->
<div class="modal" id="modal-reservation" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.75); z-index:999; align-items:center; justify-content:center;">
    <div class="form-box" style="position:relative; max-width:420px;">
        <button class="modal-close" style="position:absolute;top:1rem;right:1rem;background:none;border:none;color:var(--white-dim);font-size:1.5rem;cursor:pointer;">&times;</button>
        <h1 style="font-size:1.4rem;">Réserver un service</h1>
        <p id="modal-res-nom" style="color:var(--gold); margin-bottom:1.5rem;"></p>
        <form id="reservation-form" action="services.php" method="POST">
            <input type="hidden" name="action" value="reserver">
            <input type="hidden" name="service_id" id="res-service-id">
            <div class="form-group">
                <label>Date de réservation</label>
                <input type="date" name="date_reservation" min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Heure</label>
                <input type="time" name="heure" min="08:00" max="18:00" required>
            </div>
            <button type="submit" class="btn btn-gold btn-full">Confirmer la réservation</button>
        </form>
    </div>
</div>

<!-- Modal Commande -->
<div class="modal" id="modal-commande" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.75); z-index:999; align-items:center; justify-content:center;">
    <div class="form-box" style="position:relative; max-width:420px;">
        <button class="modal-close" style="position:absolute;top:1rem;right:1rem;background:none;border:none;color:var(--white-dim);font-size:1.5rem;cursor:pointer;">&times;</button>
        <h1 style="font-size:1.4rem;">Commander</h1>
        <p id="modal-cmd-nom" style="color:var(--gold); margin-bottom:1.5rem;"></p>
        <form id="commande-form" action="services.php" method="POST">
            <input type="hidden" name="action" value="commander">
            <input type="hidden" name="service_id" id="cmd-service-id">
            <div class="form-group">
                <label>Quantité</label>
                <input type="number" name="quantite" id="cmd-qty" min="1" max="10" value="1" required>
            </div>
            <div class="form-group">
                <label>Total estimé</label>
                <input type="text" id="cmd-total" readonly style="color:var(--gold); font-weight:700;">
            </div>
            <button type="submit" class="btn btn-gold btn-full">Passer la commande</button>
        </form>
    </div>
</div>

<script>
const reserveButtons = document.querySelectorAll('.btn-reserve');
const orderButtons = document.querySelectorAll('.btn-order');
const modalRes = document.getElementById('modal-reservation');
const modalCmd = document.getElementById('modal-commande');

reserveButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('res-service-id').value = btn.dataset.serviceId;
        document.getElementById('modal-res-nom').textContent = btn.dataset.serviceNom;
        modalRes.style.display = 'flex';
    });
});

orderButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('cmd-service-id').value = btn.dataset.serviceId;
        document.getElementById('modal-cmd-nom').textContent = btn.dataset.serviceNom;
        const prix = parseFloat(btn.dataset.prix);
        document.getElementById('cmd-total').value = prix + ' DT';
        document.getElementById('cmd-qty').addEventListener('input', e => {
            document.getElementById('cmd-total').value = (prix * parseInt(e.target.value||1)) + ' DT';
        });
        modalCmd.style.display = 'flex';
    });
});

document.querySelectorAll('.modal-close').forEach(btn => {
    btn.addEventListener('click', () => {
        modalRes.style.display = 'none';
        modalCmd.style.display = 'none';
    });
});

// AJAX reservation
document.getElementById('reservation-form').addEventListener('submit', async e => {
    e.preventDefault();
    const data = new FormData(e.target);
    const res = await fetch('services.php', {method:'POST', body: data});
    const json = await res.json();
    modalRes.style.display = 'none';
    window.showToast(json.message, json.success ? 'success' : 'error');
});

// AJAX commande
document.getElementById('commande-form').addEventListener('submit', async e => {
    e.preventDefault();
    const data = new FormData(e.target);
    const res = await fetch('services.php', {method:'POST', body: data});
    const json = await res.json();
    modalCmd.style.display = 'none';
    window.showToast(json.message, json.success ? 'success' : 'error');
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
