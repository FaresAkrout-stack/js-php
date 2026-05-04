</main>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <span class="logo"><?= SITE_NAME ?></span>
            <p>Votre partenaire pour des projets web réussis.</p>
        </div>
        <div class="footer-links">
            <h4>Navigation</h4>
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <a href="<?= SITE_URL ?>/pages/services.php">Services</a>
            <?php if (isLoggedIn()): ?>
                <a href="<?= SITE_URL ?>/pages/compte.php">Mon Compte</a>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/pages/login.php">Connexion</a>
            <?php endif; ?>
        </div>
        <div class="footer-info">
            <h4>Contact</h4>
            <p>contact@servicepro.com</p>
            <p>+216 XX XXX XXX</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Tous droits réservés.</p>
    </div>
</footer>

<script src="<?= SITE_URL ?>/public/js/main.js"></script>
</body>
</html>
