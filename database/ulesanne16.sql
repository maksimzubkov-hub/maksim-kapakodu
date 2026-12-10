-- Ülesanne 16 - tabel tootajad turvaliseks sisselogimiseks
ALTER TABLE tootajad
ADD UNIQUE (email);

ALTER TABLE tootajad
MODIFY lisatud DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;

-- Asenda SIIA_RASI failist hash.php saadud räsiga (algab $2y$...)
UPDATE tootajad
SET parool = 'SIIA_RASI'
WHERE email = 'maksim@kapakodu.ee';
