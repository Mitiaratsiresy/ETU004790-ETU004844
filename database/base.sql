-- 1. Versement minimum journalier par moto
ALTER TABLE moto
    ADD COLUMN versement_minimum DECIMAL(10,2) NOT NULL DEFAULT 0.00;


CREATE TABLE param_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    taux_normal DECIMAL(5,2) NOT NULL,
    taux_reduit DECIMAL(5,2) NOT NULL,
    date_application DATE NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO param_salaire (taux_normal, taux_reduit, date_application)
VALUES (25.00, 8.00, '2020-01-01');

CREATE TABLE IF NOT EXISTS salaire_journalier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_jour DATE NOT NULL,
    livreur_id INT NOT NULL,
    moto_id INT NOT NULL,
    versement_jour DECIMAL(10,2) NOT NULL,
    versement_minimum DECIMAL(10,2) NOT NULL,
    taux_applique DECIMAL(5,2) NOT NULL,
    salaire DECIMAL(10,2) NOT NULL,
    calculated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);
