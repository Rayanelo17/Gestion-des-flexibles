-- Script pour créer la table historique_flexibles
CREATE TABLE IF NOT EXISTS historique_flexibles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flexible_id INT NOT NULL,
    statut VARCHAR(50) NOT NULL,
    date_changement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    compteur INT DEFAULT 0,
    FOREIGN KEY (flexible_id) REFERENCES flexibles(id) ON DELETE CASCADE
);

-- Index pour améliorer les performances
CREATE INDEX idx_historique_flexible_id ON historique_flexibles(flexible_id);
CREATE INDEX idx_historique_date ON historique_flexibles(date_changement); 