# Ülesanne 4 - SQL funktsioonid

## 1. Leia varjupaigas olevate loomade koguarv

`COUNT(*)` loeb kokku kõik tabeli read.

```sql
SELECT COUNT(*) AS loomi_kokku
FROM loomad;
```

**Tulemus:**

| loomi_kokku |
|---|
| 21 |

## 2. Leia koerte koguarv

`WHERE` jätab alles ainult koerad ja `COUNT(*)` loeb need kokku.

```sql
SELECT COUNT(*) AS koeri_kokku
FROM loomad
WHERE liik = 'Koer';
```

**Tulemus:**

| koeri_kokku |
|---|
| 11 |

## 3. Leia kõigi loomade vanuste summa

`SUM()` liidab kokku kõigi loomade vanused.

```sql
SELECT SUM(vanus) AS vanuste_summa
FROM loomad;
```

**Tulemus:**

| vanuste_summa |
|---|
| 85 |

## 4. Leia loomade keskmine vanus

`AVG()` arvutab keskmise ja `ROUND(..., 1)` ümardab ühe komakohani.

```sql
SELECT ROUND(AVG(vanus), 1) AS keskmine_vanus
FROM loomad;
```

**Tulemus:**

| keskmine_vanus |
|---|
| 4.0 |

## 5. Kuva, mitu looma on igast liigist

`GROUP BY` rühmitab loomad liigi järgi ja `COUNT(*)` loeb iga rühma.

```sql
SELECT liik, COUNT(*) AS arv
FROM loomad
GROUP BY liik
ORDER BY liik;
```

**Tulemus:**

| liik | arv |
|---|---|
| Kass | 9 |
| Koer | 11 |
| Küülik | 1 |

## 6. Kuva iga liigi keskmine vanus

Iga liigi kohta arvutatakse keskmine vanus.

```sql
SELECT liik, ROUND(AVG(vanus), 1) AS keskmine_vanus
FROM loomad
GROUP BY liik
ORDER BY liik;
```

**Tulemus:**

| liik | keskmine_vanus |
|---|---|
| Kass | 3.7 |
| Koer | 4.6 |
| Küülik | 1.0 |

## 7. Kuva, mitu looma on igas staatuses

Loomad rühmitatakse staatuse järgi.

```sql
SELECT staatus, COUNT(*) AS arv
FROM loomad
GROUP BY staatus
ORDER BY staatus;
```

**Tulemus:**

| staatus | arv |
|---|---|
| saadaval | 12 |
| broneeritud | 5 |
| hoolduses | 4 |

## 8. Kuva ainult need staatused, kus on vähemalt kolm looma

`HAVING` filtreerib rühmi pärast `GROUP BY`-d (`WHERE` töötab ainult üksikute ridade peal).

```sql
SELECT staatus, COUNT(*) AS arv
FROM loomad
GROUP BY staatus
HAVING COUNT(*) >= 3
ORDER BY staatus;
```

**Tulemus:**

| staatus | arv |
|---|---|
| saadaval | 12 |
| broneeritud | 5 |
| hoolduses | 4 |
