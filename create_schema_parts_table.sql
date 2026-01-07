-- Script pour créer la table schema_parts
CREATE TABLE IF NOT EXISTS schema_parts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(100) NOT NULL,
    numero INT,
    x INT DEFAULT 0,
    y INT DEFAULT 0,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Index pour améliorer les performances
CREATE INDEX idx_schema_reference ON schema_parts(reference);
CREATE INDEX idx_schema_numero ON schema_parts(numero); 