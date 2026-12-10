-- Ülesanne 02 - andmebaasi loomine ja andmete importimine
-- Käsud sisestatakse VS Code'i terminalis MySQL-i käsureale (mysql -u root -p)

CREATE DATABASE kapakodu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kapakodu;

CREATE TABLE loomad (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nimi VARCHAR(100) NOT NULL,
    liik VARCHAR(50) NOT NULL,
    sugu ENUM('isane', 'emane') NOT NULL,
    vanus INT UNSIGNED NOT NULL,
    sunnikuupaev DATE,
    suurus ENUM('väike', 'keskmine', 'suur') NOT NULL,
    varvus VARCHAR(100) NOT NULL,
    asukoht VARCHAR(100) NOT NULL,
    luhikirjeldus VARCHAR(255) NOT NULL,
    kirjeldus TEXT NOT NULL,
    pilt VARCHAR(255) NOT NULL,
    staatus ENUM('saadaval', 'broneeritud', 'hoolduses') NOT NULL DEFAULT 'saadaval',
    steriliseeritud BOOLEAN NOT NULL DEFAULT 0,
    kiibistatud BOOLEAN NOT NULL DEFAULT 0
);

DESCRIBE loomad;

-- Tabeli struktuuri muutmine: uus veerg lisatud
ALTER TABLE loomad ADD lisatud DATE NOT NULL;

-- Kaks looma INSERT käsuga
INSERT INTO loomad (nimi, liik, sugu, vanus, sunnikuupaev, suurus, varvus, asukoht, luhikirjeldus, kirjeldus, pilt, staatus, steriliseeritud, kiibistatud, lisatud) VALUES
('Pontu', 'Koer', 'isane', 4, '2022-03-15', 'keskmine', 'Pruun', 'Viljandi', 'Lõbus koer', 'Pontu on rõõmsameelne ja armastab palliga mängida.', 'pontu.jpg', 'saadaval', 1, 1, '2026-06-28'),
('Kiki', 'Kass', 'emane', 2, '2024-04-02', 'väike', 'Must', 'Tartu', 'Hell kass', 'Kiki armastab soojas kohas magada.', 'kiki.jpg', 'saadaval', 0, 1, '2026-06-29');

SELECT * FROM loomad;

-- CSV import (vajadusel luba see enne: SET GLOBAL local_infile = 1;)
-- Logi välja (EXIT;) ja uuesti sisse: mysql --local-infile=1 -u root -p
USE kapakodu;

LOAD DATA LOCAL INFILE 'C:/laragon/www/maksim-kapakodu/database/loomad.csv'
INTO TABLE loomad
CHARACTER SET utf8mb4
FIELDS TERMINATED BY ','
ENCLOSED BY '"'
LINES TERMINATED BY '\r\n'
IGNORE 1 LINES
(nimi, liik, sugu, vanus, sunnikuupaev, suurus, varvus, asukoht, luhikirjeldus, kirjeldus, pilt, staatus, steriliseeritud, kiibistatud, lisatud);

SELECT COUNT(*) FROM loomad;
SELECT id, nimi, liik, staatus FROM loomad;

-- Varukoopia (käivita tavalises terminalis, mitte MySQL-i sees):
-- mysqldump -u root -p --result-file=database/kapakodu.sql kapakodu
