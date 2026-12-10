-- Ülesanne 10 - menüü andmebaasist
CREATE TABLE menu (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nimetus VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL,
    ikoon VARCHAR(100) DEFAULT NULL,
    jarjekord INT NOT NULL DEFAULT 0,
    aktiivne TINYINT(1) NOT NULL DEFAULT 1,
    loodud TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu (nimetus, url, ikoon, jarjekord) VALUES
('Avaleht', 'index.php', 'house', 1),
('Kõik loomad', 'all_animals.php', 'paw', 2),
('Kontakt', 'contact.php', 'envelope', 3);
