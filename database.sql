-- =============================================
-- Projet PHP/JS - Base de données
-- =============================================

CREATE DATABASE IF NOT EXISTS projet_phpjs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE projet_phpjs;

-- Table utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    disponible TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table réservations
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    date_reservation DATE NOT NULL,
    heure TIME NOT NULL,
    statut ENUM('en_attente','confirme','annule') DEFAULT 'en_attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- Table commandes
CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    quantite INT DEFAULT 1,
    total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente','payee','annulee') DEFAULT 'en_attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- Admin par défaut (password: admin123)
INSERT INTO users (nom, prenom, email, password, role) VALUES
('Admin', 'Super', 'admin@projet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Services de démo
INSERT INTO services (nom, description, prix, disponible) VALUES
('Consultation Web', 'Analyse et conseil pour votre projet web', 150.00, 1),
('Développement Frontend', 'Création d''interfaces modernes et responsives', 300.00, 1),
('Développement Backend', 'API REST, bases de données, serveurs', 400.00, 1),
('Design UI/UX', 'Maquettes et prototypes interactifs', 250.00, 1),
('Maintenance Site', 'Maintenance mensuelle de votre site', 100.00, 1),
('Formation PHP/JS', 'Formation personnalisée PHP et JavaScript', 200.00, 1);
