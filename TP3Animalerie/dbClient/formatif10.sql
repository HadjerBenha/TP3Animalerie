-- schema.sql


CREATE TABLE IF NOT EXISTS client (id INTEGER PRIMARY KEY AUTOINCREMENT,
                                      nom TEXT NOT NULL,
                                      cree_le DATETIME DEFAULT CURRENT_TIMESTAMP,
                                      nombre_animaux INTEGER NOT NULL DEFAULT 0,
                                      montant_total_paye REAL DEFAULT 0.0
);

CREATE TABLE IF NOT EXISTS animal (
                                      id INTEGER PRIMARY KEY AUTOINCREMENT,
                                      espece_animal TEXT NOT NULL UNIQUE,
                                      cout_animal REAL NOT NULL
);

INSERT OR IGNORE INTO client (nom, nombre_animaux, montant_total_paye)
VALUES ('John Doe', 1, 50.0);
