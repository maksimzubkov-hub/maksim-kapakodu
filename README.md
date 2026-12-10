# Maksim Käpakodu

## Kirjeldus

Maksim Käpakodu on loomade varjupaiga veebirakendus, mis võimaldab külastajatel tutvuda varjupaigas olevate loomadega ning administraatoril hallata kogu varjupaiga infot.

Autor: Maksim Zubkov, IS25

## Hindamismudel

### Front-end ehk avalik osa

- [x] Veebirakendusel on avaleht, kus kuvatakse loomade nimekiri koos piltidega
- [ ] Loomi saab otsida nime järgi
- [ ] Loomi saab filtreerida
- [x] Looma valimisel kuvatakse tema detailvaade
- [ ] Külastaja saab saata päringu kontaktivormi kaudu
- [x] Veebirakendus kohandub erinevate ekraanisuurustega
- [x] Veebivormid sisaldavad kliendipoolset valideerimist

### Back-end ehk haldus

- [ ] Administraator saab sisse logida
- [ ] Administraator saab hallata loomade andmeid (lisada, muuta ja kustutada CRUD)
- [ ] Administraator saab hallata liikide andmeid
- [ ] Administraator saab hallata tõugude andmeid
- [ ] Administraator saab hallata kasutajate andmeid
- [ ] Administraator saab hallata saabunud kontaktipäringuid
- [ ] Administraator näeb veebirakenduse statistikat

### Tehnilised nõuded

- [x] Veebirakendus kasutab HTML-i, CSS-i ja Bootstrapi
- [x] Veebirakendus kasutab PHP-d andmete töötlemiseks
- [x] Andmed salvestatakse MySQL andmebaasi
- [x] Veebirakendus kohandub erinevate ekraanisuurustega (responsive disain)
- [x] Veebivormid sisaldavad kliendipoolset valideerimist
- [ ] Veebirakendus järgib kursuse jooksul õpitud turvalise programmeerimise põhimõtteid
- [x] Lähtekood on korrektselt struktureeritud ja loetav
- [x] Projekt on hallatud Gitiga ja üles laaditud GitHubi
- [x] Projekt sisaldab ajakohast README.md faili

## Käivitamine

1. Kopeeri projekt kausta `C:\laragon\www\maksim-kapakodu`
2. Impordi andmebaas failist `database/kapakodu.sql` (phpMyAdmin -> Import)
3. Ava brauseris `http://localhost/maksim-kapakodu/`
