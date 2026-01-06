# SeeSzczecin - Motyw WordPress

Nowoczesny motyw turystyczny dla Szczecina. Poznaj atrakcje, planuj wycieczki, odkrywaj miasto.

## Wymagania

- WordPress 6.0+
- PHP 8.0+

## Instalacja

1. Skopiuj folder `seeszczecin` do `/wp-content/themes/`
2. W panelu WordPress przejdź do **Wygląd > Motywy**
3. Aktywuj motyw "SeeSzczecin"
4. Przejdź do **Wygląd > Importuj demo** aby załadować przykładowe treści

## Co zostanie utworzone automatycznie

Po aktywacji motywu zostaną utworzone:

### Strony
- Start (strona główna)
- Blog (strona z wpisami)
- Informator Turysty
- Kontakt
- Noclegi
- Wycieczki
- Rowery
- Karaoke
- Współpraca

### Typ treści "Atrakcje"
- Custom Post Type z archiwum na `/atrakcje`
- Taksonomia "Kategoria" (hierarchiczna)
- Taksonomia "Dzielnica" (tagi)
- Pola niestandardowe (czas zwiedzania, adres, godziny, ceny, współrzędne GPS)

### Menu
- Menu główne (Start, Atrakcje, Informator, Blog, Kontakt)
- Menu stopki

### Kategorie atrakcji
- Klasyki
- Natura
- Rodzinnie
- Na deszcz
- Zimą

## Demo Content

Po aktywacji motywu pojawi się powiadomienie z linkiem do importu demo.
Import utworzy:
- 10 przykładowych atrakcji
- 3 przykładowe wpisy blogowe
- Kategorie i taksonomie

## Struktura motywu

```
seeszczecin/
├── assets/
│   ├── css/
│   │   ├── main.css
│   │   └── single-attraction.css
│   ├── js/
│   │   └── main.js
│   └── img/
├── inc/
│   ├── custom-post-types.php
│   ├── meta-boxes.php
│   ├── template-functions.php
│   ├── contact-form.php
│   └── theme-activation.php
├── template-parts/
│   ├── cards/
│   │   ├── card-attraction.php
│   │   └── card-post.php
│   └── sections/
│       ├── related-attractions.php
│       └── related-posts.php
├── templates/
│   ├── template-informator.php
│   ├── template-kontakt.php
│   ├── template-service.php
│   └── template-wspolpraca.php
├── style.css
├── functions.php
├── header.php
├── footer.php
├── index.php
├── front-page.php
├── home.php
├── page.php
├── single.php
├── single-atrakcja.php
├── archive.php
├── archive-atrakcja.php
├── taxonomy-kategoria_atrakcji.php
├── taxonomy-dzielnica.php
├── search.php
├── searchform.php
├── 404.php
├── comments.php
└── screenshot.png
```

## Funkcjonalności

### Formularz kontaktowy
Wbudowany formularz kontaktowy z:
- Walidacją po stronie serwera
- Zabezpieczeniem nonce
- Ochroną honeypot przed spamem
- Wyborem tematu wiadomości
- Zgodą na przetwarzanie danych

### Responsywność
- Mobile-first design
- Breakpointy: 480px, 768px, 1024px
- Dostępna nawigacja mobilna z aria-expanded

### SEO
- Obsługa meta description (pole niestandardowe)
- Breadcrumbs
- Semantic HTML
- Open Graph placeholders

### Wydajność
- Brak jQuery (vanilla JS)
- CSS variables
- Lazy loading obrazów
- Defer scripts

## Personalizacja

### Kolory
Edytuj zmienne CSS w `style.css`:
```css
:root {
    --color-primary: #1a5f7a;
    --color-secondary: #f39c12;
    /* ... */
}
```

### Logo
Przejdź do **Wygląd > Dostosuj > Tożsamość witryny** i dodaj własne logo.

### Menu
Edytuj menu w **Wygląd > Menu**.

### Widgety stopki
Dodaj widżety w **Wygląd > Widżety** do obszarów:
- Stopka - Kolumna 1
- Stopka - Kolumna 2
- Stopka - Kolumna 3

## Wsparcie dla Gutenberga

Motyw wspiera edytor blokowy Gutenberg:
- Szerokie i pełnoszerokościowe bloki
- Style dla bloków
- Responsywne embedy

## Licencja

GNU General Public License v2 or later

## Autor

SeeSzczecin Team
https://seeszczecin.pl

