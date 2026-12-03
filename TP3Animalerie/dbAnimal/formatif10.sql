-- schema.sql

-- Création de la table utilisateurs
CREATE TABLE IF NOT EXISTS utilisateur (
                                            id INTEGER PRIMARY KEY AUTOINCREMENT,
                                            nom TEXT NOT NULL,
                                            email TEXT NOT NULL UNIQUE,
                                            cree_le DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Création de la table articles
CREATE TABLE IF NOT EXISTS information (
                                        id INTEGER PRIMARY KEY AUTOINCREMENT,
                                        utilisateur_id INTEGER,
                                        information TEXT NOT NULL,
                                        FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
    );

CREATE TABLE IF NOT EXISTS bonbon (
                                           id INTEGER PRIMARY KEY AUTOINCREMENT,
                                           nom TEXT NOT NULL UNIQUE,
                                           cout real
    );

INSERT OR IGNORE INTO utilisateur (nom, email)
VALUES ('John Doe', 'john.doe@example.com');