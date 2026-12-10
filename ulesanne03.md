# Ülesanne 3 - andmete muutmine ja otsimine

## 1. Kuva kõik loomad

Päring kuvab tabelist loomad kõik kirjed. Et tulemus oleks loetav, kuvan ainult olulisemad veerud.

```sql
SELECT id, nimi, liik, sugu, vanus, staatus
FROM loomad;
```

**Tulemus:**

| id | nimi | liik | sugu | vanus | staatus |
|---|---|---|---|---|---|
| 1 | Pontu | Koer | isane | 4 | saadaval |
| 2 | Kiki | Kass | emane | 2 | saadaval |
| 3 | Rex | Koer | isane | 2 | saadaval |
| 4 | Mimi | Kass | emane | 6 | saadaval |
| 5 | Bruno | Koer | isane | 5 | broneeritud |
| 6 | Bella | Koer | emane | 1 | saadaval |
| 7 | Miisu | Kass | emane | 4 | broneeritud |
| 8 | Nurr | Kass | isane | 3 | hoolduses |
| 9 | Musti | Koer | isane | 3 | saadaval |
| 10 | Lotte | Koer | emane | 7 | saadaval |
| 11 | Pätu | Kass | isane | 2 | saadaval |
| 12 | Kribu | Küülik | emane | 1 | saadaval |
| 13 | Roki | Koer | isane | 8 | hoolduses |
| 14 | Lumi | Kass | emane | 5 | saadaval |
| 15 | Marta | Koer | emane | 4 | broneeritud |
| 16 | Simba | Kass | isane | 2 | saadaval |
| 17 | Bobby | Koer | isane | 6 | hoolduses |
| 18 | Kiisu | Kass | emane | 1 | saadaval |
| 19 | Rufi | Koer | isane | 2 | saadaval |
| 20 | Muri | Koer | emane | 9 | hoolduses |
| 21 | Triibu | Kass | isane | 7 | broneeritud |
| 22 | Sipsik | Kass | emane | 3 | saadaval |

22 rows in set

## 2. Kuva ühe looma kõik andmed tema nime järgi

Päring otsib looma nime järgi ja kuvab tema kõik andmed (`*`).

```sql
SELECT *
FROM loomad
WHERE nimi = 'Rex';
```

**Tulemus:**

| id | nimi | liik | sugu | vanus | sunnikuupaev | suurus | varvus | asukoht | luhikirjeldus | kirjeldus | pilt | staatus | steriliseeritud | kiibistatud | lisatud |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| 3 | Rex | Koer | isane | 2 | 2023-05-12 | keskmine | Kuldne | Tallinn | Sõbralik koer | Energiat täis ja armastab jalutuskäike. | rex.jpg | saadaval | 1 | 1 | 2026-07-01 |

1 row in set

## 3. Kuva kõik vähemalt viieaastased loomad

Tingimus `>=` leiab loomad, kelle vanus on 5 aastat või rohkem.

```sql
SELECT id, nimi, liik, vanus
FROM loomad
WHERE vanus >= 5;
```

**Tulemus:**

| id | nimi | liik | vanus |
|---|---|---|---|
| 4 | Mimi | Kass | 6 |
| 5 | Bruno | Koer | 5 |
| 10 | Lotte | Koer | 7 |
| 13 | Roki | Koer | 8 |
| 14 | Lumi | Kass | 5 |
| 17 | Bobby | Koer | 6 |
| 20 | Muri | Koer | 9 |
| 21 | Triibu | Kass | 7 |

8 rows in set

## 4. Kuva kõik loomad, kelle nimi algab M-tähega

`LIKE 'M%'` leiab nimed, mis algavad M-tähega. `%` tähendab ükskõik milliseid järgnevaid märke.

```sql
SELECT id, nimi, liik
FROM loomad
WHERE nimi LIKE 'M%';
```

**Tulemus:**

| id | nimi | liik |
|---|---|---|
| 4 | Mimi | Kass |
| 7 | Miisu | Kass |
| 9 | Musti | Koer |
| 15 | Marta | Koer |
| 20 | Muri | Koer |

5 rows in set

## 5. Kuva kõik saadaval olevad loomad tähestikulises järjekorras

Päring valib ainult saadaval olevad loomad ja järjestab need `ORDER BY` abil nime järgi.

```sql
SELECT id, nimi, liik, staatus
FROM loomad
WHERE staatus = 'saadaval'
ORDER BY nimi;
```

**Tulemus:**

| id | nimi | liik | staatus |
|---|---|---|---|
| 6 | Bella | Koer | saadaval |
| 18 | Kiisu | Kass | saadaval |
| 2 | Kiki | Kass | saadaval |
| 12 | Kribu | Küülik | saadaval |
| 10 | Lotte | Koer | saadaval |
| 14 | Lumi | Kass | saadaval |
| 4 | Mimi | Kass | saadaval |
| 9 | Musti | Koer | saadaval |
| 11 | Pätu | Kass | saadaval |
| 1 | Pontu | Koer | saadaval |
| 3 | Rex | Koer | saadaval |
| 19 | Rufi | Koer | saadaval |
| 16 | Simba | Kass | saadaval |
| 22 | Sipsik | Kass | saadaval |

14 rows in set

## 6. Kuva kolm kõige vanemat looma

Loomad järjestatakse vanuse järgi kahanevalt (`DESC`) ja `LIMIT 3` jätab alles kolm esimest. Võrdse vanuse korral järjestatakse nime järgi.

```sql
SELECT id, nimi, liik, vanus
FROM loomad
ORDER BY vanus DESC, nimi
LIMIT 3;
```

**Tulemus:**

| id | nimi | liik | vanus |
|---|---|---|---|
| 20 | Muri | Koer | 9 |
| 13 | Roki | Koer | 8 |
| 10 | Lotte | Koer | 7 |

3 rows in set

## 7. Muuda ühe looma staatus väärtuseks broneeritud

Rexi staatus oli `saadaval`. `UPDATE` muudab selle `broneeritud`-ks. `WHERE` tingimus on kohustuslik, muidu muudetaks kõiki loomi.

```sql
UPDATE loomad
SET staatus = 'broneeritud'
WHERE id = 3;

SELECT id, nimi, staatus FROM loomad WHERE id = 3;
```

**Tulemus:**

Query OK, 1 row affected
Rows matched: 1  Changed: 1  Warnings: 0

| id | nimi | staatus |
|---|---|---|
| 3 | Rex | broneeritud |

## 8. Kustuta vabalt valitud IDga loom

Kustutan looma, mille id on 2 (Kiki). Pärast kustutamist kontrollin, et sellist kirjet enam ei ole.

```sql
DELETE FROM loomad
WHERE id = 2;

SELECT * FROM loomad WHERE id = 2;
```

**Tulemus:**

Query OK, 1 row affected

Empty set
