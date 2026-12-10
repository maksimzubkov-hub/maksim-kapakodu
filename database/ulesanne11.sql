-- Ülesanne 11 - näidissõnumid tabelisse paringud
-- (tabel paringud loodi juba ülesandes 6 ER-diagrammi põhjal)
INSERT INTO paringud (loom_id, nimi, email, teema, sonum, staatus) VALUES
(3, 'Karl Kask', 'karl@example.com', 'Looma adopteerimine', 'Soovin tulla Rexiga tutvuma.', 'uus'),
(5, 'Mari Mets', 'mari@example.com', 'Looma adopteerimine', 'Kas Bruno on veel saadaval?', 'menetluses'),
(NULL, 'Jaan Saar', 'jaan@example.com', 'Vabatahtlik töö', 'Soovin nädalavahetustel vabatahtlikuna aidata.', 'uus');
