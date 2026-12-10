-- Ülesanne 06 - andmebaasi täiendamine ER-diagrammi põhjal
-- NB! Tabel tootajad luuakse enne seda käsitsi phpMyAdmini kaudu (vt juhend).
-- Käivita phpMyAdminis: vali andmebaas kapakodu -> SQL -> kleebi -> Go

-- 1. Puuduvad tabelid
CREATE TABLE liigid (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nimetus VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE toud (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    liik_id INT UNSIGNED NOT NULL,
    nimetus VARCHAR(100) NOT NULL
);

CREATE TABLE paringud (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    loom_id INT UNSIGNED NULL,
    nimi VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    teema VARCHAR(255) NOT NULL,
    sonum TEXT NOT NULL,
    staatus ENUM('uus', 'menetluses', 'lopetatud') NOT NULL DEFAULT 'uus',
    lisatud DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 2. Näidisandmed
INSERT INTO liigid (nimetus) VALUES
('Koer'),
('Kass'),
('Küülik');

INSERT INTO toud (liik_id, nimetus) VALUES
(1, 'Segavereline'),
(1, 'Labrador'),
(1, 'Saksa lambakoer'),
(1, 'Kuldne retriiver'),
(2, 'Kodukass'),
(2, 'Briti lühikarvaline'),
(2, 'Maine Coon'),
(3, 'Kääbusküülik'),
(3, 'Hermeliinküülik');

INSERT INTO tootajad (nimi, email, telefon, parool, roll, lisatud) VALUES
('Maksim Zubkov', 'maksim@kapakodu.ee', '55510001', 'salasona', 'admin', NOW()),
('Mari Maasikas', 'mari@kapakodu.ee', '55510002', 'salasona', 'töötaja', NOW()),
('Jaan Tamm', 'jaan@kapakodu.ee', '55510003', 'salasona', 'töötaja', NOW()),
('Kati Kask', 'kati@kapakodu.ee', '55510004', 'salasona', 'töötaja', NOW());

-- 3. Võõrvõtmeväljad tabelisse loomad
ALTER TABLE loomad
    ADD liik_id INT UNSIGNED NULL AFTER id,
    ADD toug_id INT UNSIGNED NULL AFTER liik_id,
    ADD tootaja_id INT UNSIGNED NULL AFTER toug_id;

-- 4. Tekstilised liigid -> ID-d
UPDATE loomad
JOIN liigid ON liigid.nimetus = loomad.liik
SET loomad.liik_id = liigid.id;

-- Tõud (kellel pole eraldi määratud, saab oma liigi tavalise tõu)
UPDATE loomad
SET toug_id = CASE nimi
    WHEN 'Rex' THEN 4
    WHEN 'Bruno' THEN 3
    WHEN 'Bella' THEN 2
    WHEN 'Roki' THEN 3
    WHEN 'Bobby' THEN 3
    WHEN 'Marta' THEN 2
    WHEN 'Mimi' THEN 6
    WHEN 'Lumi' THEN 7
    WHEN 'Simba' THEN 7
    WHEN 'Kribu' THEN 8
    ELSE CASE liik_id WHEN 1 THEN 1 WHEN 2 THEN 5 WHEN 3 THEN 8 END
END;

-- Vastutav töötaja (jagan loomad nelja töötaja vahel)
UPDATE loomad
SET tootaja_id = MOD(id - 1, 4) + 1;

-- 5. Kontroll: see päring peab tagastama 0 rida
SELECT id, nimi FROM loomad
WHERE liik_id IS NULL OR toug_id IS NULL OR tootaja_id IS NULL;

-- 6. Väljad kohustuslikuks ja vana tekstiveerg liik ära
ALTER TABLE loomad
    MODIFY liik_id INT UNSIGNED NOT NULL,
    MODIFY toug_id INT UNSIGNED NOT NULL,
    MODIFY tootaja_id INT UNSIGNED NOT NULL,
    DROP COLUMN liik;

-- 7. Võõrvõtmed (FOREIGN KEY)
ALTER TABLE toud
    ADD CONSTRAINT fk_toud_liik FOREIGN KEY (liik_id) REFERENCES liigid(id)
    ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE loomad
    ADD CONSTRAINT fk_loomad_liik FOREIGN KEY (liik_id) REFERENCES liigid(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
    ADD CONSTRAINT fk_loomad_toug FOREIGN KEY (toug_id) REFERENCES toud(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
    ADD CONSTRAINT fk_loomad_tootaja FOREIGN KEY (tootaja_id) REFERENCES tootajad(id)
    ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE paringud
    ADD CONSTRAINT fk_paringud_loom FOREIGN KEY (loom_id) REFERENCES loomad(id)
    ON DELETE RESTRICT ON UPDATE CASCADE;
