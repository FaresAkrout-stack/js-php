# Projet PHP/JS — ServicePro

## Description
Plateforme de réservation et commande de services web, développée en PHP natif et JavaScript vanilla.

---

## Stack technique
- **Backend** : PHP 8+ (PDO, sessions, password_hash)
- **Frontend** : HTML5, CSS3, JavaScript ES6+ (fetch API, IntersectionObserver)
- **Base de données** : MySQL / MariaDB
- **Pas de framework** (vanilla PHP + JS)

---

## Installation

### 1. Prérequis
- PHP >= 8.0
- MySQL / MariaDB
- Serveur web (Apache/Nginx) ou PHP built-in server

### 2. Base de données
```sql
-- Importer le fichier SQL :
mysql -u root -p < database.sql
```

### 3. Configuration
Éditer `includes/config.php` :
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'votre_mot_de_passe');
define('DB_NAME', 'projet_phpjs');
define('SITE_URL', 'http://localhost/projet_php_js');
```

### 4. Lancer le projet
**Option A — Apache/WAMP/XAMPP :**
Placer le dossier dans `htdocs/` ou `www/` et accéder à `http://localhost/projet_php_js`

**Option B — PHP built-in server :**
```bash
cd projet_php_js
php -S localhost:8000
# Accéder à http://localhost:8000
```

---

## Comptes de démo

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | admin@projet.com | password |

> Note : Le hash en base correspond à `password_hash('password', PASSWORD_DEFAULT)`

---

## Structure du projet

```
projet_php_js/
├── index.php               # Page d'accueil
├── database.sql            # Schéma + données initiales
├── includes/
│   ├── config.php          # Config BDD + fonctions utilitaires
│   ├── header.php          # Entête HTML + navbar
│   └── footer.php          # Pied de page
├── pages/
│   ├── register.php        # Inscription
│   ├── login.php           # Connexion
│   ├── logout.php          # Déconnexion
│   ├── compte.php          # Mon compte (modifier profil + mdp)
│   ├── services.php        # Catalogue services (réserver/commander)
│   ├── reservations.php    # Mes réservations
│   └── commandes.php       # Mes commandes
├── admin/
│   ├── index.php           # Dashboard admin (statistiques)
│   ├── clients.php         # Gestion clients
│   ├── services.php        # Gestion services (CRUD + upload image)
│   ├── reservations.php    # Gestion réservations (changer statut)
│   └── commandes.php       # Gestion commandes + stats revenus
└── public/
    ├── css/style.css       # Feuille de style principale
    ├── js/main.js          # JavaScript (AJAX, modales, animations)
    └── img/uploads/        # Images uploadées (créé automatiquement)
```

---

## Fonctionnalités

### Côté Utilisateur
- ✅ Inscription (validation côté serveur)
- ✅ Connexion / Déconnexion (sessions PHP)
- ✅ Consulter et modifier le compte
- ✅ Réserver un service (AJAX + modal)
- ✅ Commander un service (AJAX + modal)
- ✅ Voir et annuler ses réservations/commandes

### Côté Administration
- ✅ Tableau de bord avec statistiques temps réel
- ✅ Gérer les clients (liste, suppression)
- ✅ Gérer les services (CRUD complet + upload image)
- ✅ Gérer les réservations (confirmer/annuler)
- ✅ Gérer les commandes (marquer payée/annuler)
- ✅ Statistiques revenus par service (graphe en barres)

---

## Entités gérées (4 entités)
1. **USER** — Authentification, profil, rôles
2. **SERVICE** — Catalogue avec images et prix
3. **RESERVATION** — Créneaux avec date/heure
4. **COMMANDE** — Panier avec quantité et total

---

## Git
```bash
git init
git add .
git commit -m "Initial commit - projet PHP/JS ServicePro"
```

---

## Auteur
Projet réalisé dans le cadre du module PHP/JS.
