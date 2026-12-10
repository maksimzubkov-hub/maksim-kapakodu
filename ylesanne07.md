# Ülesanne 7 - tabelite ühendamine

## 1. Kuva kõik loomad koos nende liigi ja tõu nimetusega

`JOIN` ühendab tabeli loomad tabelitega liigid ja toud võõrvõtmete `liik_id` ja `toug_id` kaudu.

```sql
SELECT loomad.nimi, liigid.nimetus AS liik, toud.nimetus AS toug
FROM loomad
JOIN liigid ON loomad.liik_id = liigid.id
JOIN toud ON loomad.toug_id = toud.id
ORDER BY loomad.id;
```

**Tulemus:**

| nimi | liik | toug |
|---|---|---|
| Pontu | Koer | Segavereline |
| Rex | Koer | Kuldne retriiver |
| Mimi | Kass | Briti lühikarvaline |
| Bruno | Koer | Saksa lambakoer |
| Bella | Koer | Labrador |
| Miisu | Kass | Kodukass |
| Nurr | Kass | Kodukass |
| Musti | Koer | Segavereline |
| Lotte | Koer | Segavereline |
| Pätu | Kass | Kodukass |
| Kribu | Küülik | Kääbusküülik |
| Roki | Koer | Saksa lambakoer |
| Lumi | Kass | Maine Coon |
| Marta | Koer | Labrador |
| Simba | Kass | Maine Coon |
| Bobby | Koer | Saksa lambakoer |
| Kiisu | Kass | Kodukass |
| Rufi | Koer | Segavereline |
| Muri | Koer | Segavereline |
| Triibu | Kass | Kodukass |
| Sipsik | Kass | Kodukass |

## 2. Kuva kõik loomad koos vastutava töötaja nimega

Tabelid loomad ja tootajad ühendatakse välja `tootaja_id` kaudu.

```sql
SELECT loomad.nimi, tootajad.nimi AS tootaja
FROM loomad
JOIN tootajad ON loomad.tootaja_id = tootajad.id
ORDER BY loomad.id;
```

**Tulemus:**

| nimi | tootaja |
|---|---|
| Pontu | Maksim Zubkov |
| Rex | Jaan Tamm |
| Mimi | Kati Kask |
| Bruno | Maksim Zubkov |
| Bella | Mari Maasikas |
| Miisu | Jaan Tamm |
| Nurr | Kati Kask |
| Musti | Maksim Zubkov |
| Lotte | Mari Maasikas |
| Pätu | Jaan Tamm |
| Kribu | Kati Kask |
| Roki | Maksim Zubkov |
| Lumi | Mari Maasikas |
| Marta | Jaan Tamm |
| Simba | Kati Kask |
| Bobby | Maksim Zubkov |
| Kiisu | Mari Maasikas |
| Rufi | Jaan Tamm |
| Muri | Kati Kask |
| Triibu | Maksim Zubkov |
| Sipsik | Mari Maasikas |

## 3. Kuva kõik saadaval olevad loomad koos liigi nimetusega

`JOIN` toob juurde liigi nimetuse ja `WHERE` jätab alles saadaval olevad loomad.

```sql
SELECT loomad.nimi, liigid.nimetus AS liik, loomad.staatus
FROM loomad
JOIN liigid ON loomad.liik_id = liigid.id
WHERE loomad.staatus = 'saadaval'
ORDER BY loomad.id;
```

**Tulemus:**

| nimi | liik | staatus |
|---|---|---|
| Pontu | Koer | saadaval |
| Mimi | Kass | saadaval |
| Bella | Koer | saadaval |
| Musti | Koer | saadaval |
| Lotte | Koer | saadaval |
| Pätu | Kass | saadaval |
| Kribu | Küülik | saadaval |
| Lumi | Kass | saadaval |
| Simba | Kass | saadaval |
| Kiisu | Kass | saadaval |
| Rufi | Koer | saadaval |
| Sipsik | Kass | saadaval |

## 4. Kuva kõik loomad tähestikulises järjekorras koos liigi nimetusega (aliased)

Tabelitele on antud lühikesed nimed (aliased) `l` ja `li`, mis teevad päringu lühemaks.

```sql
SELECT l.nimi, li.nimetus AS liik
FROM loomad AS l
JOIN liigid AS li ON l.liik_id = li.id
ORDER BY l.nimi;
```

**Tulemus:**

| nimi | liik |
|---|---|
| Bella | Koer |
| Bobby | Koer |
| Bruno | Koer |
| Kiisu | Kass |
| Kribu | Küülik |
| Lotte | Koer |
| Lumi | Kass |
| Marta | Koer |
| Miisu | Kass |
| Mimi | Kass |
| Muri | Koer |
| Musti | Koer |
| Nurr | Kass |
| Pätu | Kass |
| Pontu | Koer |
| Rex | Koer |
| Roki | Koer |
| Rufi | Koer |
| Simba | Kass |
| Sipsik | Kass |
| Triibu | Kass |

## 5. LEFT JOIN - kõik loomad koos vastutava töötaja nimega

`LEFT JOIN` kuvab kõik loomad ka siis, kui loomal töötajat ei oleks (siis oleks töötaja väärtus NULL). Meie andmetes on igal loomal töötaja olemas.

```sql
SELECT loomad.nimi, tootajad.nimi AS tootaja
FROM loomad
LEFT JOIN tootajad ON loomad.tootaja_id = tootajad.id
ORDER BY loomad.nimi;
```

**Tulemus:**

| nimi | tootaja |
|---|---|
| Bella | Mari Maasikas |
| Bobby | Maksim Zubkov |
| Bruno | Maksim Zubkov |
| Kiisu | Mari Maasikas |
| Kribu | Kati Kask |
| Lotte | Mari Maasikas |
| Lumi | Mari Maasikas |
| Marta | Jaan Tamm |
| Miisu | Jaan Tamm |
| Mimi | Kati Kask |
| Muri | Kati Kask |
| Musti | Maksim Zubkov |
| Nurr | Kati Kask |
| Pätu | Jaan Tamm |
| Pontu | Maksim Zubkov |
| Rex | Jaan Tamm |
| Roki | Maksim Zubkov |
| Rufi | Jaan Tamm |
| Simba | Kati Kask |
| Sipsik | Mari Maasikas |
| Triibu | Maksim Zubkov |

## 6. Kuva loomade nimed ja nende liigid alampäringu abil

Alampäring sulgudes leiab iga looma kohta liigi nimetuse tabelist liigid.

```sql
SELECT nimi,
       (SELECT nimetus FROM liigid WHERE liigid.id = loomad.liik_id) AS liik
FROM loomad
ORDER BY id;
```

**Tulemus:**

| nimi | liik |
|---|---|
| Pontu | Koer |
| Rex | Koer |
| Mimi | Kass |
| Bruno | Koer |
| Bella | Koer |
| Miisu | Kass |
| Nurr | Kass |
| Musti | Koer |
| Lotte | Koer |
| Pätu | Kass |
| Kribu | Küülik |
| Roki | Koer |
| Lumi | Kass |
| Marta | Koer |
| Simba | Kass |
| Bobby | Koer |
| Kiisu | Kass |
| Rufi | Koer |
| Muri | Koer |
| Triibu | Kass |
| Sipsik | Kass |

## 7. Iga töötaja nimi, tema loomade arv ja loomade nimed ühel real

`COUNT()` loeb töötaja loomad ja `GROUP_CONCAT()` paneb loomade nimed ühele reale komadega eraldatult.

```sql
SELECT t.nimi AS tootaja,
       COUNT(l.id) AS loomade_arv,
       GROUP_CONCAT(l.nimi ORDER BY l.nimi SEPARATOR ', ') AS loomad
FROM tootajad AS t
LEFT JOIN loomad AS l ON l.tootaja_id = t.id
GROUP BY t.id, t.nimi
ORDER BY t.nimi;
```

**Tulemus:**

| tootaja | loomade_arv | loomad |
|---|---|---|
| Jaan Tamm | 5 | Marta, Miisu, Pätu, Rex, Rufi |
| Kati Kask | 5 | Kribu, Mimi, Muri, Nurr, Simba |
| Maksim Zubkov | 6 | Bobby, Bruno, Musti, Pontu, Roki, Triibu |
| Mari Maasikas | 5 | Bella, Kiisu, Lotte, Lumi, Sipsik |
