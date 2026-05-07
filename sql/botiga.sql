CREATE TABLE IF NOT EXISTS desenvolupadors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    pais VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS videojocs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titol VARCHAR(150) NOT NULL,
    genere VARCHAR(100),
    preu DECIMAL(6,2),
    data_llancament DATE,
    id_desenvolupador INT,
    FOREIGN KEY (id_desenvolupador) REFERENCES desenvolupadors(id) ON DELETE SET NULL
);

INSERT INTO desenvolupadors (nom, pais) VALUES
('Nintendo', 'Japó'),
('CD Projekt Red', 'Polònia'),
('FromSoftware', 'Japó');

INSERT INTO videojocs (titol, genere, preu, data_llancament, id_desenvolupador) VALUES
('The Legend of Zelda: Breath of the Wild', 'Aventura', 59.99, '2017-03-03', 1),
('Cyberpunk 2077', 'RPG / Acció', 39.99, '2020-12-10', 2),
('Elden Ring', 'RPG / Acció', 59.99, '2022-02-25', 3);
