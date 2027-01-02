# Grań

Aplikacja pomaga wybrać szlak w polskich Tatrach. Użytkownik filtruje trasy po ekspozycji, trudności, kondycji, długości, przewyższeniu i schroniskach, a potem ogląda opis szlaku oraz crux ze zdjęciami.

## Autorzy i zakres odpowiedzialności

- Adrian Waligóra — całość aplikacji: Docker, MVC, baza, logowanie, role, upload, poczta i widoki.

## Opis problemu i główne funkcje

W Tatrach łatwo wybrać trasę ponad swoje możliwości. Grań zbiera parametry szlaków i pokazuje najtrudniejsze miejsca, żeby decyzja o wyjściu była świadoma.

Główne funkcje:

- lista i filtrowanie szlaków,
- szczegóły szlaku i cruxu,
- mapa satelitarna, profil wysokości i punkty pętli z pliku GPX,
- rejestracja, logowanie i wylogowanie,
- role `USER` i `ADMIN`,
- panel administratora: dodawanie szlaku, dodawanie, edycja i usuwanie cruxu, usuwanie szlaku,
- upload zdjęć oraz film z YouTube z zakresem od–do,
- e-mail powitalny po rejestracji,
- jasny i ciemny motyw.

Przepływ demo:

1. Wejdź na stronę główną i otwórz listę szlaków.
2. Ustaw filtry, np. ekspozycję wysoką.
3. Otwórz Dolinę Pięciu Stawów i sprawdź mapę, profil wysokości oraz punkty pętli.
4. Zaloguj się jako administrator i dodaj albo usuń crux.
5. Zarejestruj nowe konto i sprawdź wiadomość w Mailpit.

## Zrzuty ekranu

Zrzuty pochodzą z działającej aplikacji, nie z prototypu.

### Widok webowy

![Strona główna na komputerze](docs/screenshots/web-home.png)
![Lista szlaków na komputerze](docs/screenshots/web-trails.png)
![Szczegóły szlaku na komputerze](docs/screenshots/web-trail.png)
![Szczegóły cruxu na komputerze](docs/screenshots/web-crux.png)
![Logowanie na komputerze](docs/screenshots/web-login.png)

### Widok mobilny

![Strona główna na telefonie](docs/screenshots/mobile-home.png)
![Lista szlaków na telefonie](docs/screenshots/mobile-trails.png)
![Szczegóły szlaku na telefonie](docs/screenshots/mobile-trail.png)
![Szczegóły cruxu na telefonie](docs/screenshots/mobile-crux.png)
![Logowanie na telefonie](docs/screenshots/mobile-login.png)

## Architektura

Aplikacja używa własnego MVC bez frameworka.

```text
przeglądarka
  -> Nginx
  -> public/index.php
  -> Routing
  -> Controller
  -> Repository / Service
  -> PostgreSQL albo SMTP
  -> View
  -> HTML
```

Warstwy:

- `public/index.php` — punkt wejścia, sesja i rejestracja tras.
- `src/Routing.php` — dopasowanie metody HTTP i adresu.
- `src/controllers/` — odbiór żądania, walidacja i wybór widoku.
- `src/Repository/` — zapytania SQL i mapowanie wierszy na obiekty.
- `src/Service/` — upload plików, odczyt GPX i wysyłka poczty.
- `src/Model/`, `src/Dto/`, `src/ValueObject/` — dane domenowe.
- `public/views/` — szablony HTML.

Kontroler nie zawiera SQL ani pełnego HTML. Widok nie łączy się z bazą. Zależności idą od kontrolera do repozytorium albo serwisu.

## Diagram ERD bazy danych

Diagram opisuje aktualny schemat. Po dodaniu widoku, wyzwalacza albo funkcji trzeba go zaktualizować.

```mermaid
erDiagram
    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password_hash
        varchar role
        timestamptz created_at
        timestamptz updated_at
    }

    TRAILS {
        bigint id PK
        varchar name
        varchar region
        text description
        numeric length_km
        integer elevation_m
        numeric duration_hours
        varchar exposure
        smallint technical
        smallint fitness
        boolean has_hut
        varchar image_path
        varchar image_alt
        varchar gpx_path
        timestamptz created_at
        timestamptz updated_at
    }

    TRAIL_WAYPOINTS {
        bigint id PK
        bigint trail_id FK
        varchar name
        float latitude
        float longitude
        integer elevation_m
        integer sort_order
        timestamptz created_at
    }

    CRUXES {
        bigint id PK
        bigint trail_id FK
        varchar name
        text description
        integer sort_order
        varchar image_path
        varchar video_path
        timestamptz created_at
        timestamptz updated_at
    }

    CRUX_MEDIA {
        bigint id PK
        bigint crux_id FK
        varchar kind
        varchar path
        varchar alt
        integer sort_order
        integer start_seconds
        integer end_seconds
        timestamptz created_at
    }

    TRAILS ||--o{ CRUXES : contains
    TRAILS ||--o{ TRAIL_WAYPOINTS : marks
    CRUXES ||--o{ CRUX_MEDIA : has
```

`users` nie ma klucza obcego do szlaków, bo konta służą do logowania i ról, a nie do własności tras.

## Routing / endpointy

| Metoda | Adres | Opis |
|---|---|---|
| GET | `/` | Strona główna |
| GET | `/trails` | Lista szlaków, filtry w query string |
| GET | `/trails/{id}` | Szczegóły szlaku, mapa GPX i profil wysokości |
| GET | `/trails/{id}/cruxes/{cruxId}` | Szczegóły cruxu |
| GET/POST | `/login` | Logowanie |
| GET/POST | `/register` | Rejestracja |
| POST | `/logout` | Wylogowanie |
| GET/POST | `/trails/new` | Dodanie szlaku, tylko ADMIN |
| GET/POST | `/trails/{id}/edit` | Edycja szlaku, tylko ADMIN |
| GET/POST | `/trails/{id}/cruxes/new` | Dodanie cruxu, tylko ADMIN |
| GET/POST | `/trails/{id}/cruxes/{cruxId}/edit` | Edycja cruxu, tylko ADMIN |
| POST | `/trails/{id}/cruxes/{cruxId}/delete` | Usunięcie cruxu, tylko ADMIN |
| POST | `/trails/{id}/delete` | Usunięcie szlaku, tylko ADMIN |

Nieistniejący identyfikator zwraca 404. Gość na chronionej trasie dostaje 401. Zalogowany użytkownik bez roli ADMIN dostaje 403.

Przykład zapytania z JOIN używanego przy szczegółach cruxu:

```sql
SELECT c.id, c.trail_id, c.name, c.description, c.sort_order,
       c.image_path, c.video_path, c.created_at, c.updated_at
FROM cruxes c
INNER JOIN trails t ON t.id = c.trail_id
WHERE c.id = :crux_id AND t.id = :trail_id
```

Lista szlaków liczy cruxy przez `LEFT JOIN cruxes` i `COUNT`.

Klucze obce mają `ON DELETE CASCADE`: usunięcie szlaku usuwa jego cruxy i punkty GPX, a usunięcie cruxu usuwa media. Dzięki temu nie zostają osierocone rekordy.

Na istniejącej bazie, która powstała przed mapą GPX, trzeba dodać kolumnę i tabelę:

```bash
Get-Content database/10-trails-gpx.sql | docker compose exec -T db psql -U docker -d db
Get-Content database/11-seed-trail-gpx.sql | docker compose exec -T db psql -U docker -d db
Get-Content database/12-seed-more-trails.sql | docker compose exec -T db psql -U docker -d db
Get-Content database/13-seed-szpiglas-and-cruxes.sql | docker compose exec -T db psql -U docker -d db
Get-Content database/14-crux-youtube-video.sql | docker compose exec -T db psql -U docker -d db
```

Plik GPX można przygotować na [mapa-turystyczna.pl](https://mapa-turystyczna.pl/). Każda trasa w Grani jest pętlą albo przejściem w dwie strony, więc start jest też metą.

## Uruchomienie przez Docker

Wymagania: Docker oraz Docker Compose.

```bash
git clone https://github.com/AWaligoraa/wdpai-project
cd my-app
copy .env.example .env
docker compose up --build -d
```

Na Linuxie i macOS zamiast `copy` użyj `cp .env.example .env`.

Adresy:

- aplikacja HTTPS: https://localhost:8443
- HTTP przekierowuje na HTTPS: http://localhost:8080
- Mailpit: http://localhost:8025
- pgAdmin: http://localhost:5050

Porty można zmienić w `.env` przez `APP_PORT`, `APP_HTTPS_PORT`, `MAILPIT_PORT` i `PGADMIN_PORT`.

Kontenery łączą się po nazwach usług: `server`, `php`, `db`, `mailpit`. Dane PostgreSQL są w wolumenie `postgres_data`.

Przy pierwszym starcie pustego wolumenu Docker wczytuje `database/gran.sql`. Kolejne starty nie nadpisują bazy. Żeby odtworzyć dane od zera:

```bash
docker compose down -v
docker compose up --build -d
```

## Zmienne środowiskowe

Repozytorium zawiera `.env.example`. Plik `.env` nie jest commitowany.

| Zmienna | Znaczenie |
|---|---|
| `APP_PORT` | Port HTTP |
| `APP_HTTPS_PORT` | Port HTTPS |
| `POSTGRES_DB` / `DB_NAME` | Nazwa bazy |
| `POSTGRES_USER` / `DB_USER` | Użytkownik bazy |
| `POSTGRES_PASSWORD` / `DB_PASSWORD` | Hasło bazy |
| `DB_HOST` | Host bazy, w Compose: `db` |
| `DB_PORT` / `POSTGRES_PORT` | Port PostgreSQL |
| `MAIL_HOST` | Host SMTP, lokalnie `mailpit` |
| `MAIL_PORT` | Port SMTP |
| `MAIL_FROM` | Adres nadawcy |
| `MAIL_FROM_NAME` | Nazwa nadawcy |
| `MAILPIT_PORT` | Panel Mailpit |
| `PGADMIN_*` | Konto i port pgAdmin |

Hasła bazy i poczty nie są wpisane w kodzie PHP. Aplikacja czyta je ze środowiska kontenera.

## Import bazy i dane demonstracyjne

Aktualny eksport to `database/gran.sql`. Zawiera schemat, ograniczenia i bezpieczne dane demo, bez prawdziwych danych osobowych.

Ręczny import na pustej bazie:

```bash
docker compose exec -T db psql -U docker -d db -f /docker-entrypoint-initdb.d/01-gran.sql
```

Jeśli plik nie jest zamontowany w kontenerze:

```bash
Get-Content database/gran.sql | docker compose exec -T db psql -U docker -d db
```

Konta demonstracyjne:

| Rola | E-mail | Hasło |
|---|---|---|
| ADMIN | `admin@gran.local` | `Admin12345` |
| USER | `user@gran.local` | `User12345` |

W bazie jest 14 szlaków. Trzy pierwsze to Orla Perć, Czerwone Wierchy i Dolina Pięciu Stawów. Orla Perć ma 3 cruxy ze zdjęciami. Kolejne 10 to popularne pętle: Morskie Oko, Rysy, Giewont, Kasprowy Wierch, Kościelec, Świnica, Zawrat, Nosal, Dolina Kościeliska i Dolina Chochołowska. Jest też pętla na Szpiglasowy Wierch. Cruxy ze zdjęciami są na Orlej Perci, Szpiglasowym Wierchu, Rysach, Kościelcu, Świnicy, Giewoncie i Zawracie. Parametry nowych pętli pochodzą z mapa-turystyczna.pl i dotyczą przejścia w dwie strony. Każdy szlak demo ma zdjęcie profilowe oraz plik GPX z pętlą i ponumerowanymi punktami. Dla Doliny Pięciu Stawów punkty to Palenica Białczańska, Wodogrzmoty Mickiewicza, Wodospad Siklawa, schronisko i ponownie Palenica Białczańska.

## Testy

Testy jednostkowe są w katalogu `tests/` i korzystają z PHPUnit. Nie wymagają bazy danych.

```bash
docker compose exec php composer install
docker compose exec php composer test
```

Albo bezpośrednio:

```bash
docker compose exec php vendor/bin/phpunit
```

## Raport WCAG

Data sprawdzenia: 30.12.2026.

Narzędzie: axe-core 4.x, uruchomione na stronie głównej, liście szlaków, szczegółach szlaku, szczegółach cruxu i logowaniu.

Wynik: 0 naruszeń na każdym z pięciu widoków. Dodatkowo sprawdzono szerokości 390, 768 i 1280 px, obsługę klawiatury, etykiety, teksty alternatywne i fokus. Na tych widokach nie ma poziomego przewijania. Pierwszy Tab ustawia fokus na linku „Przejdź do treści”.

Naprawione problemy:

- dodany link „Przejdź do treści”,
- widoczny fokus na linkach i polach formularza,
- jaśniejsze linki i tytuły kart w ciemnym motywie,
- ciemny tekst na jasnych etykietach zdjęć,
- komunikaty walidacji formularzy pojawiają się nad formularzem i są ogłaszane przez `role="alert"`.

![Lista szlaków w ciemnym motywie](docs/screenshots/web-trails.png)
![Logowanie na telefonie](docs/screenshots/mobile-login.png)

## Security Bingo

| Pole | Dowód |
|---|---|
| Hashowanie haseł | `password_hash()` i `password_verify()` w `SecurityController` |
| Zapytania parametryzowane | PDO `prepare()` w repozytoriach |
| Walidacja danych | walidacja serwerowa formularzy oraz `public/js/forms.js` |
| Kodowanie wyjścia | `htmlspecialchars()` w widokach |
| Autoryzacja po stronie serwera | `requireLogin()` i `requireAdmin()` |
| Ochrona formularzy | token CSRF w sesji i `hash_equals()` |
| Bezpieczne cookie sesji | `HttpOnly`, `SameSite=Lax`, `Secure` przy HTTPS |
| Regeneracja sesji | `session_regenerate_id(true)` po logowaniu |
| Bezpieczny upload | MIME, rozmiar, rozszerzenie i unikalna nazwa w `UploadService` |
| HTTPS przy logowaniu | logowanie i rejestracja tylko przez HTTPS |
| Sekrety poza kodem | `.env` i `.env.example` |

## Zadanie CRON i wysyłka e-mail

CRON nie jest jeszcze dodany.

Po rejestracji aplikacja wysyła wiadomość powitalną przez SMTP. Lokalnie poczta trafia do Mailpit pod http://localhost:8025. Host, port i nadawca pochodzą ze zmiennych środowiskowych. Błąd wysyłki nie blokuje utworzenia konta; użytkownik widzi komunikat na stronie logowania.

## Deploy

Aplikacja nie jest jeszcze wdrożona publicznie. Link i opis środowiska produkcyjnego trzeba dopisać po publikacji wersji z gałęzi `main`.
