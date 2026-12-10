-- Tabel tootajad (sama, mis phpMyAdminis käsitsi loodud).
-- Kasuta ainult siis, kui käsitsi loomine ebaõnnestus.
CREATE TABLE tootajad (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nimi VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefon VARCHAR(30) NOT NULL,
    parool VARCHAR(255) NOT NULL,
    roll ENUM('admin', 'töötaja') NOT NULL,
    lisatud DATETIME NOT NULL
);
