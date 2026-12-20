# MP1: Zielony Serwis Rowerowy

Mini projekt MP1 z przedmiotu Systemy zarządzania treścią (CMS), Collegium Da Vinci, rok akad. 2026/2027.
Autor: Kevin Ratajczak, grupa 2. Prowadzący: mgr inż. Łukasz Grala.
Środowisko: WordPress + MariaDB w GitHub Codespaces (Docker Compose), motyw Twenty Twenty-Five.

## 1. Firma
**Nazwa:** Zielony Serwis Rowerowy
**Branża:** serwis i wypożyczalnia rowerów (fikcyjna firma)
**Oferta:** naprawy rowerów (ekspresowe w 24 h), przeglądy sezonowe, wypożyczalnia rowerów miejskich i trekkingowych.
**Grupa docelowa:** osoby dojeżdżające rowerem do pracy oraz turyści i rodziny.

## 2. Persony

### Persona 1: Marek, 35 lat, pracownik biurowy
- **Cel:** szybko naprawić rower, którym dojeżdża do pracy.
- **Problem:** brak czasu, nie wie, ile kosztuje naprawa i jak długo potrwa.
- **Urządzenie:** smartfon.
- **Oczekiwana akcja (CTA):** „Umów serwis”.

### Persona 2: Ania, 28 lat, turystka
- **Cel:** wypożyczyć rower na weekend.
- **Problem:** nie wie, jakie rowery są dostępne i ile kosztują.
- **Urządzenie:** laptop.
- **Oczekiwana akcja (CTA):** „Zapytaj o dostępność”.

## 3. Mapa strony
- Strona główna
- Oferta
  - Serwis
  - Wypożyczalnia
- Cennik
- O nas
- Aktualności
- Kontakt
- Polityka prywatności (link w stopce)

## 4. Dlaczego WordPress
WordPress działa na 40,2% wszystkich stron i ma 58,7% rynku CMS (W3Techs, październik 2026), więc ma ogromną społeczność, wtyczki i łatwo znaleźć specjalistów do jego utrzymania. Jako system self-hosted daje firmie pełną kontrolę nad danymi i kosztami, bez abonamentu i uzależnienia od dostawcy (lock-in) jak w Wix. Shopify jest nastawiony na sklepy, a Drupal to rozwiązanie dla dużych portali i sektora publicznego, więc dla małego serwisu usługowego byłby zbyt skomplikowany.

## 5. Styl i kontrast (WCAG 1.4.3, min. 4,5:1)

Paleta: tło `#ffffff`, tekst `#1a1a1a`, kolor marki `#0b5d7a`, okładka `#536e52`. Czcionka: Inter (zainstalowana lokalnie przez Bibliotekę czcionek WordPressa). Kolory linków i przycisków oraz układ kolumn ustawiono w Dodatkowym CSS, bo Style globalne motywu nie udostępniały tych pól.

| Para | Tekst | Tło | Kontrast | Wynik | Źródło |
|---|---|---|---|---|---|
| Biały tekst na okładce | `#ffffff` | `#536e52` | 5,64:1 | spełnia | WebAIM |
| Tekst na stronie | `#1a1a1a` | `#ffffff` | 17,4:1 | spełnia | obliczone wg wzoru WCAG |
| Linki i nagłówki usług | `#0b5d7a` | `#ffffff` | 7,34:1 | spełnia | obliczone wg wzoru WCAG |
| Tekst przycisku na okładce | `#0b5d7a` | `#ffffff` | 7,34:1 | spełnia | obliczone wg wzoru WCAG |
| Tekst w stopce | `#ffffff` | `#1a1a1a` | 17,4:1 | spełnia | obliczone wg wzoru WCAG |

Okładka ma nakładkę `#1a3e18` o kryciu 75% (`#1a3e18bf`) na białym tle. Kolor wynikowy to `#536e52`.

## 6. Dostępność: audyt (szczegóły w `raport-dostepnosci.pdf`)

| Narzędzie | Strona | Wynik przed | Wynik po |
|---|---|---|---|
| Lighthouse (Accessibility) | główna | 100 | [uzupełnij] |
| WAVE | główna | 0 błędów, 2 błędy kontrastu (fałszywy alarm), 6 alertów | [uzupełnij] |
| WAVE | Kontakt | 0 błędów, 8 alertów (brak H1, fieldset bez legendy, 6 × „Possible heading”) | [uzupełnij] |
| axe DevTools | główna | 0 problemów | [uzupełnij] |

**Fałszywy alarm WAVE (kontrast 1:1):** WAVE nie uwzględnia przezroczystości nakładki okładki i porównuje biały tekst z białym tłem strony. Rzeczywisty kontrast to 5,64:1.

## 7. Prawo i prywatność
- **Polityka prywatności:** strona `/polityka-prywatnosci/` z danymi fikcyjnej firmy, link w stopce.
- **Cookies:** strona nie używa cookies analitycznych ani reklamowych, nie osadza map, filmów ani treści zewnętrznych, więc baner zgody nie jest wymagany.
- **Czcionki:** hostowane lokalnie (RODO).
- **Formularz kontaktowy:** zgoda RODO nie jest domyślnie zaznaczona.
- **Akt o dostępności:** firma jest mikroprzedsiębiorcą usługowym bez sklepu internetowego, więc zwykle nie podlega ustawie (obowiązuje od 28.06.2025). Dostępność wdrożono mimo to jako dobrą praktykę.

## 8. Źródła i licencje

| Element | Autor | Licencja | Link |
|---|---|---|---|
| WordPress | społeczność WordPress | GPLv2+ | wordpress.org |
| Motyw Twenty Twenty-Five | zespół WordPress | GPLv2+ | wordpress.org/themes |
| Contact Form 7 | Takayuki Miyoshi | GPLv2+ | wordpress.org/plugins/contact-form-7 |
| Czcionka Inter | autorzy z Google Fonts | SIL OFL 1.1 | fonts.google.com |

Strona nie zawiera zdjęć ani ikon z zewnętrznych źródeł.

## 9. Zawartość repozytorium
- `docker-compose.yml`: WordPress + MariaDB (Codespaces)
- `tresci.xml`: eksport treści (Narzędzia, Eksport)
- `patterns/hero-cta.php`: wzorzec bloków (zadanie rozszerzone L2 B1)
- `theme.json`: paleta i typografia
- `zrzuty/`: zrzuty strony (desktop i telefon) oraz audytów
- `raport-dostepnosci.pdf`: raport dostępności

## 10. Użycie AI
- **Narzędzie:** Claude (Anthropic).
- **Do czego:** planowanie kroków laboratorium, diagnozowanie problemów (m.in. adres `localhost` w Codespaces), szkice kodu CSS, formularza Contact Form 7, `hero-cta.php` i `theme.json`, tekst polityki prywatności, szablony README i raportu dostępności oraz obliczenia kontrastu.
- **Co poprawiłem/-am ręcznie:** opisy person, mapę strony, wybór firmy i kolorów, konfigurację środowiska w Codespaces, układ strony głównej, uruchomienie audytów (Lighthouse, WAVE, axe) i zrzuty ekranu. 
- Treści i kod wygenerowane przez AI zostały sprawdzone na działającej stronie; potrafię wyjaśnić każdy element oddanej pracy.
