-- schema.sql


CREATE TABLE IF NOT EXISTS client (id INTEGER PRIMARY KEY AUTOINCREMENT,
                                      nom TEXT NOT NULL,
                                      nombre_animaux INTEGER NOT NULL DEFAULT 0,
                                      montant_total_paye REAL DEFAULT 0.0
);

CREATE TABLE IF NOT EXISTS animal (
                                      id INTEGER PRIMARY KEY AUTOINCREMENT,
                                      sorte TEXT NOT NULL,
                                      cout REAL NOT NULL,
                                      idProprio INTEGER NOT NULL DEFAULT 1,
                                      FOREIGN KEY (idProprio) REFERENCES client(id)
);
create table if not exists table_commune(
                                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                                    client_id INTEGER NOT NULL,
                                    animal_id INTEGER NOT NULL,
                                    date_achat DATETIME DEFAULT CURRENT_TIMESTAMP,
                                    FOREIGN KEY (client_id) REFERENCES client(id),
                                    FOREIGN KEY (animal_id) REFERENCES animal(id)
);


INSERT OR IGNORE INTO client (nom, nombre_animaux, montant_total_paye)
VALUES ('John Doe', 1, 50.0),
       ('Myrian Trore', 2, 100.0),
       ('Josiane koffi', 4, 150.0),
       ('christian Tremblay', 3, 250.0),
       ('Hugues Yaya', 1, 50.0),
       ('mireille dalou', 4, 450.0),
       ('Carine Behou', 6, 650.0),
       ('francise Doa', 8, 1000.0),
       ('olivier mason', 1, 550.0),
       ('asley kalou', 2, 250.0);

