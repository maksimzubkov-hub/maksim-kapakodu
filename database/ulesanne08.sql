-- Ülesanne 08
-- 1. Rakenduse kasutaja (kui ei loo seda phpMyAdmini User accounts kaudu)
CREATE USER 'kapakodu_app'@'localhost' IDENTIFIED BY 'Kapakodu2026';
GRANT SELECT, INSERT, UPDATE, DELETE ON kapakodu.* TO 'kapakodu_app'@'localhost';

-- 2. Piltide nimed vastavaks kaustas assets/images olevate failidega
UPDATE loomad SET pilt = 'default.png';
UPDATE loomad SET pilt = 'rex.png' WHERE nimi = 'Rex';
UPDATE loomad SET pilt = 'mimi.png' WHERE nimi = 'Mimi';
UPDATE loomad SET pilt = 'musti.png' WHERE nimi = 'Musti';
UPDATE loomad SET pilt = 'triibik.png' WHERE nimi = 'Triibu';
