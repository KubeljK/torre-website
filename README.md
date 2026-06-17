# Torre d.o.o. — spletna stran

Spletne strani in tema za **Torre d.o.o.** (delo na višini — sanacije, čiščenje, montaža, arboristika).

Repozitorij vsebuje tri ločene dele:

## `proposals/` — predlog "Alpine Summit" (statični HTML)
Dovršena enostranska predstavitvena stran (`A-alpine-summit.html`) z video ozadjem v heroju, galerijo projektov z lightboxom, storitvami, statistiko, blogom in kontaktnim obrazcem. Vključuje tudi pravne podstrani.

- `A-alpine-summit.html` — glavna stran
- `politika-zasebnosti.html`, `pogoji-uporabe.html`, `piskotki.html` — pravne strani
- `assets/` — video + plakat, fotografije galerije, `legal.css`

Zaženeš lokalno s poljubnim statičnim strežnikom, npr.:
```bash
python3 -m http.server 8000
# → http://localhost:8000/proposals/A-alpine-summit.html
```

## `torre-si/` — trenutna stran torre.si ("v izdelavi", posodobljena)
Obstoječa "Coming Soon" stran (BootstrapMade *Maundy*), posodobljena z video ozadjem, napisom "Dela na višini" in pravilnimi storitvami. Samostojna in pripravljena za objavo.

```bash
python3 -m http.server 8000
# → http://localhost:8000/torre-si/index.html
```

## `wordpress/` — WordPress tema (port "Alpine Summit" dizajna)
Lastna tema **`torre-alpine`**, ki verno reproducira predlog iz `proposals/`, z urejanjem vsebine prek WordPressa: Prilagodi (hero, kontakt, statistika), CPT **Projekti** (+ kategorije = filtri galerije) in **Storitve**, native objave za blog, ter strani za pravna besedila.

```bash
cd wordpress
docker compose up -d
# Stran:  http://localhost:8080
# Admin:  http://localhost:8080/wp-admin  (admin / admin)
```

Tema je v `wordpress/themes/torre-alpine/`. Docker poganja WordPress + MySQL; podatkovna baza in nalaganja so v Docker volumnu (niso v repozitoriju).

> Opomba: gesla v `wordpress/docker-compose.yml` so privzeta **lokalna razvojna** gesla in jih je treba pred produkcijo zamenjati.
