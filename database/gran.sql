-- Grań: schemat i dane demonstracyjne.
-- Importuj na pustej bazie.

-- >>> database/01-create-users.sql
CREATE TABLE users (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'USER',
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT users_role_check
        CHECK (role IN ('USER', 'ADMIN'))
);

CREATE UNIQUE INDEX users_email_unique
    ON users (LOWER(email));

-- >>> database/02-create-trails.sql
CREATE TABLE trails (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    region VARCHAR(100) NULL,
    description TEXT NULL,
    description_en TEXT NULL,
    length_km NUMERIC(6, 1) NOT NULL,
    elevation_m INTEGER NOT NULL,
    duration_hours NUMERIC(4, 1) NULL,
    exposure VARCHAR(20) NOT NULL,
    technical SMALLINT NOT NULL,
    fitness SMALLINT NOT NULL,
    has_hut BOOLEAN NOT NULL DEFAULT FALSE,
    image_path VARCHAR(255) NULL,
    image_alt VARCHAR(255) NULL,
    gpx_path VARCHAR(255) NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT trails_exposure_check
        CHECK (exposure IN ('niska', 'srednia', 'wysoka', 'skrajna')),
    CONSTRAINT trails_technical_check
        CHECK (technical BETWEEN 1 AND 5),
    CONSTRAINT trails_fitness_check
        CHECK (fitness BETWEEN 1 AND 5),
    CONSTRAINT trails_length_check
        CHECK (length_km >= 0),
    CONSTRAINT trails_elevation_check
        CHECK (elevation_m >= 0)
);

CREATE INDEX trails_exposure_idx ON trails (exposure);
CREATE INDEX trails_technical_idx ON trails (technical);
CREATE INDEX trails_fitness_idx ON trails (fitness);
CREATE INDEX trails_length_km_idx ON trails (length_km);
CREATE INDEX trails_elevation_m_idx ON trails (elevation_m);
CREATE INDEX trails_has_hut_idx ON trails (has_hut);
CREATE INDEX trails_created_at_idx ON trails (created_at DESC);

-- >>> database/03-create-cruxes.sql
CREATE TABLE cruxes (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    trail_id BIGINT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    description_en TEXT NULL,
    sort_order INTEGER NOT NULL DEFAULT 1,
    image_path VARCHAR(255) NULL,
    video_path VARCHAR(255) NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT cruxes_trail_id_fkey
        FOREIGN KEY (trail_id) REFERENCES trails (id) ON DELETE CASCADE,
    CONSTRAINT cruxes_sort_order_check
        CHECK (sort_order >= 1)
);

CREATE INDEX cruxes_trail_id_idx ON cruxes (trail_id);
CREATE INDEX cruxes_trail_id_sort_order_idx ON cruxes (trail_id, sort_order);

-- >>> database/07-create-crux-media.sql
CREATE TABLE IF NOT EXISTS crux_media (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    crux_id BIGINT NOT NULL,
    kind VARCHAR(20) NOT NULL,
    path VARCHAR(255) NOT NULL,
    alt VARCHAR(255) NULL,
    sort_order INTEGER NOT NULL DEFAULT 1,
    start_seconds INTEGER NULL,
    end_seconds INTEGER NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT crux_media_crux_id_fkey
        FOREIGN KEY (crux_id) REFERENCES cruxes (id) ON DELETE CASCADE,
    CONSTRAINT crux_media_kind_check
        CHECK (kind IN ('main_image', 'gallery_image', 'video')),
    CONSTRAINT crux_media_sort_order_check
        CHECK (sort_order >= 1),
    CONSTRAINT crux_media_start_seconds_check
        CHECK (start_seconds IS NULL OR start_seconds >= 0),
    CONSTRAINT crux_media_end_seconds_check
        CHECK (end_seconds IS NULL OR end_seconds >= 0),
    CONSTRAINT crux_media_video_range_check
        CHECK (
            start_seconds IS NULL
            OR end_seconds IS NULL
            OR end_seconds > start_seconds
        )
);

CREATE INDEX IF NOT EXISTS crux_media_crux_id_idx ON crux_media (crux_id);
CREATE INDEX IF NOT EXISTS crux_media_crux_id_kind_idx ON crux_media (crux_id, kind, sort_order);

CREATE UNIQUE INDEX IF NOT EXISTS crux_media_one_main_image_idx
    ON crux_media (crux_id)
    WHERE kind = 'main_image';

CREATE UNIQUE INDEX IF NOT EXISTS crux_media_one_video_idx
    ON crux_media (crux_id)
    WHERE kind = 'video';

-- >>> database/05-users-email-lower-unique.sql
ALTER TABLE users DROP CONSTRAINT IF EXISTS users_email_unique;
DROP INDEX IF EXISTS users_email_idx;
DROP INDEX IF EXISTS users_email_unique;

CREATE UNIQUE INDEX users_email_unique
    ON users (LOWER(email));

-- >>> database/06-users-role.sql
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS role VARCHAR(20) NOT NULL DEFAULT 'USER';

ALTER TABLE users
    DROP CONSTRAINT IF EXISTS users_role_check;

ALTER TABLE users
    ADD CONSTRAINT users_role_check
        CHECK (role IN ('USER', 'ADMIN'));

INSERT INTO users (name, email, password_hash, role)
SELECT
    'Administrator Grani',
    'admin@gran.local',
    '$2y$10$GrK6qtFI6bTmNaD2hsTDheaFEDKK7VK/9baMcGuXY9sbwqc6LIOGW',
    'ADMIN'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE LOWER(email) = 'admin@gran.local'
);

-- >>> database/04-seed-trails.sql
INSERT INTO trails (
    name,
    region,
    description,
    length_km,
    elevation_m,
    duration_hours,
    exposure,
    technical,
    fitness,
    has_hut,
    image_path,
    image_alt
) VALUES
    (
        'Orla Perć',
        'Tatry Wysokie',
        'Orla Perć to grań Tatr Wysokich między Zawratem a Kozim Wierchem. Trasa jest krótka, ale bardzo wymagająca: wąska ścieżka, ekspozycja po obu stronach, łańcuchy i drabinki. Nie nadaje się na pierwsze wyjście w Tatry Wysokie. Przed wejściem sprawdź pogodę, komunikat TOPR i czy masz pewny krok oraz brak lęku wysokości. Na kluczowych odcinkach łatwo o korek, dlatego warto ruszyć wcześnie. Jeśli pojawi się burza, oblodzenie albo zmęczenie, zejdź najbliższym zejściem zamiast iść dalej granią.',
        4.5,
        1150,
        8.0,
        'wysoka',
        5,
        5,
        FALSE,
        '/images/trail-orla-perc.jpg',
        'Grań Orlej Perci'
    ),
    (
        'Czerwone Wierchy',
        'Tatry Zachodnie',
        'Czerwone Wierchy to długa grań w Tatrach Zachodnich z szerokimi widokami na Tatry Wysokie i spokojniejszym terenem niż Orla Perć. Trasa wymaga dobrej kondycji, bo dystans i przewyższenie są duże, ale trudności techniczne są umiarkowane. Najwięcej uwagi potrzeba przy zmianie pogody: grań jest odsłonięta, a wiatr i mgła szybko zmieniają warunki. To dobry wybór dla osób, które chcą całodziennej wędrówki bez łańcuchów na każdym kroku.',
        16.2,
        1240,
        7.0,
        'srednia',
        3,
        4,
        FALSE,
        '/images/trail-czerwone-wierchy.jpg',
        'Widok z Czerwonych Wierchów'
    ),
    (
        'Dolina Pięciu Stawów',
        'Tatry Wysokie',
        'Dolina Pięciu Stawów Polskich to spokojniejsza trasa dolinna z widokiem na stawy i schroniskiem po drodze. Nachylenie jest łagodniejsze niż na graniach, a ekspozycja niska, dlatego często wybierają ją osoby o mniejszym doświadczeniu. Mimo to dystans i wysokość nadal wymagają zapasu sił, ciepłej odzieży i sprawdzenia pogody. Schronisko daje możliwość odpoczynku, ale nie zastępuje własnego planu zejścia przed zmrokiem.',
        8.0,
        420,
        6.0,
        'niska',
        2,
        3,
        TRUE,
        '/images/trail-piec-stawow.jpg',
        'Dolina Pięciu Stawów Polskich'
    );

INSERT INTO cruxes (trail_id, name, description, sort_order, image_path) VALUES
    (1, 'Komin na Kozią Przełęcz', 'Stromy komin z łańcuchami i miejscami z drabinką. Trzeba iść pojedynczo, trzymać się ubezpieczeń i nie wyprzedzać na ślepo. Przy mokrej skale albo kolejce lepiej odczekać lub zawrócić, bo upadek z tego miejsca jest bardzo niebezpieczny.', 1, '/images/crux-komin-lancuchy.jpg'),
    (1, 'Grań za Kozimi Czubami', 'Wąski, eksponowany odcinek grani za Kozimi Czubami. Ścieżka prowadzi blisko przepaści, a chwytów jest mało. Idź powoli, patrz pod nogi i nie zatrzymuj się na zdjęcia w najwęższym miejscu. Przy silnym wietrze ten fragment lepiej odpuścić.', 2, '/images/crux-gran-kozie-czuby.jpg'),
    (1, 'Żleb Kulczyńskiego', 'Stromy żleb z ekspozycją i ubezpieczeniami. Zejście albo wejście wymaga pewnego stawiania stóp, bo piarg i mokra skała szybko odbierają przyczepność. Korzystaj z łańcuchów i nie schodź żlebem w pośpiechu, zwłaszcza gdy poniżej są inni turyści.', 3, '/images/crux-zleb-kulczynskiego.jpg');

-- >>> database/08-seed-crux-media.sql
UPDATE cruxes
SET image_path = '/images/crux-komin-lancuchy.jpg'
WHERE id = 1 AND (image_path IS NULL OR image_path = '');

UPDATE cruxes
SET image_path = '/images/crux-gran-kozie-czuby.jpg'
WHERE id = 2 AND (image_path IS NULL OR image_path = '');

UPDATE cruxes
SET image_path = '/images/crux-zleb-kulczynskiego.jpg'
WHERE id = 3 AND (image_path IS NULL OR image_path = '');

INSERT INTO crux_media (crux_id, kind, path, alt, sort_order)
SELECT 1, 'main_image', '/images/crux-komin-lancuchy.jpg', 'Komin z łańcuchami na Orlej Perci. Fot. Tomasz O., domena publiczna', 1
WHERE NOT EXISTS (
    SELECT 1 FROM crux_media WHERE crux_id = 1 AND kind = 'main_image'
);

INSERT INTO crux_media (crux_id, kind, path, alt, sort_order)
SELECT 1, 'gallery_image', '/images/crux-komin-drabinka.jpg', 'Drabinka nad Kozią Przełęczą. Fot. Mychaus, CC BY-SA 2.5', 1
WHERE NOT EXISTS (
    SELECT 1 FROM crux_media WHERE crux_id = 1 AND path = '/images/crux-komin-drabinka.jpg'
);

INSERT INTO crux_media (crux_id, kind, path, alt, sort_order)
SELECT 2, 'main_image', '/images/crux-gran-kozie-czuby.jpg', 'Kozie Czuby z Koziego Wierchu. Fot. Tomasz O., domena publiczna', 1
WHERE NOT EXISTS (
    SELECT 1 FROM crux_media WHERE crux_id = 2 AND kind = 'main_image'
);

INSERT INTO crux_media (crux_id, kind, path, alt, sort_order)
SELECT 2, 'gallery_image', '/images/crux-gran-orla-perc.jpg', 'Początek Orlej Perci przy Zawracie. Fot. SkyMaja, CC BY-SA 4.0', 1
WHERE NOT EXISTS (
    SELECT 1 FROM crux_media WHERE crux_id = 2 AND path = '/images/crux-gran-orla-perc.jpg'
);

INSERT INTO crux_media (crux_id, kind, path, alt, sort_order)
SELECT 3, 'main_image', '/images/crux-zleb-kulczynskiego.jpg', 'Rysa Zaruskiego przy Żlebie Kulczyńskiego. Fot. Jerzy Opioła, CC BY-SA 4.0', 1
WHERE NOT EXISTS (
    SELECT 1 FROM crux_media WHERE crux_id = 3 AND kind = 'main_image'
);

INSERT INTO crux_media (crux_id, kind, path, alt, sort_order)
SELECT 3, 'gallery_image', '/images/crux-zleb-kozia-dolinka.jpg', 'Kozia Dolinka z Kościelca. Fot. Krzysztof Dudzik-Górnicki, CC BY 3.0', 1
WHERE NOT EXISTS (
    SELECT 1 FROM crux_media WHERE crux_id = 3 AND path = '/images/crux-zleb-kozia-dolinka.jpg'
);

-- >>> database/09-seed-demo-user.sql
INSERT INTO users (name, email, password_hash, role)
SELECT
    'Użytkownik Demo',
    'user@gran.local',
    '$2y$10$YE9PpZb6P1lOFx8/FFEJS.iFSudQXqXP9h7ymlFQfO5W.Sz9Z9os6',
    'USER'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE LOWER(email) = 'user@gran.local'
);

-- >>> database/10-trails-gpx.sql
ALTER TABLE trails
    ADD COLUMN IF NOT EXISTS gpx_path VARCHAR(255) NULL;

CREATE TABLE IF NOT EXISTS trail_waypoints (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    trail_id BIGINT NOT NULL,
    name VARCHAR(150) NOT NULL,
    latitude DOUBLE PRECISION NOT NULL,
    longitude DOUBLE PRECISION NOT NULL,
    elevation_m INTEGER NULL,
    sort_order INTEGER NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT trail_waypoints_trail_id_fkey
        FOREIGN KEY (trail_id) REFERENCES trails (id) ON DELETE CASCADE,
    CONSTRAINT trail_waypoints_sort_order_check
        CHECK (sort_order >= 1),
    CONSTRAINT trail_waypoints_latitude_check
        CHECK (latitude BETWEEN -90 AND 90),
    CONSTRAINT trail_waypoints_longitude_check
        CHECK (longitude BETWEEN -180 AND 180)
);

CREATE INDEX IF NOT EXISTS trail_waypoints_trail_id_idx
    ON trail_waypoints (trail_id, sort_order);

-- >>> database/11-seed-trail-gpx.sql
UPDATE trails
SET gpx_path = '/gpx/orla-perc.gpx'
WHERE name = 'Orla Perć';

UPDATE trails
SET gpx_path = '/gpx/czerwone-wierchy.gpx'
WHERE name = 'Czerwone Wierchy';

UPDATE trails
SET gpx_path = '/gpx/dolina-pieciu-stawow.gpx'
WHERE name = 'Dolina Pięciu Stawów';

DELETE FROM trail_waypoints
WHERE trail_id IN (
    SELECT id FROM trails WHERE name IN ('Orla Perć', 'Czerwone Wierchy', 'Dolina Pięciu Stawów')
);

INSERT INTO trail_waypoints (trail_id, name, latitude, longitude, elevation_m, sort_order)
SELECT t.id, v.name, v.latitude, v.longitude, v.elevation_m, v.sort_order
FROM trails t
JOIN (
    VALUES
        ('Orla Perć', 'Zawrat', 49.218610, 20.011390, 2159, 1),
        ('Orla Perć', 'Kozia Przełęcz', 49.219720, 20.020280, 2137, 2),
        ('Orla Perć', 'Kozi Wierch', 49.218060, 20.028610, 2291, 3),
        ('Orla Perć', 'Zawrat', 49.218610, 20.011390, 2159, 4),
        ('Czerwone Wierchy', 'Kuźnice', 49.270280, 19.980830, 1010, 1),
        ('Czerwone Wierchy', 'Przełęcz Kondracka', 49.236390, 19.933060, 1725, 2),
        ('Czerwone Wierchy', 'Ciemniak', 49.230280, 19.903890, 2096, 3),
        ('Czerwone Wierchy', 'Krzesanica', 49.231390, 19.912220, 2122, 4),
        ('Czerwone Wierchy', 'Kuźnice', 49.270280, 19.980830, 1010, 5),
        ('Dolina Pięciu Stawów', 'Palenica Białczańska', 49.252780, 20.103610, 982, 1),
        ('Dolina Pięciu Stawów', 'Wodogrzmoty Mickiewicza', 49.234170, 20.086390, 1105, 2),
        ('Dolina Pięciu Stawów', 'Wodospad Siklawa', 49.213890, 20.049170, 1610, 3),
        ('Dolina Pięciu Stawów', 'Schronisko Dolina 5 Stawów', 49.213060, 20.048060, 1671, 4),
        ('Dolina Pięciu Stawów', 'Palenica Białczańska', 49.252780, 20.103610, 982, 5)
) AS v(trail_name, name, latitude, longitude, elevation_m, sort_order)
    ON t.name = v.trail_name;


-- >>> database/12-seed-more-trails.sql
-- Popularne pętle w polskich Tatrach. Parametry: mapa-turystyczna.pl, stan na 30.12.2026.
-- Długość, przewyższenie i czas dotyczą przejścia w dwie strony: start jest też metą.

INSERT INTO trails (
    name,
    region,
    description,
    length_km,
    elevation_m,
    duration_hours,
    exposure,
    technical,
    fitness,
    has_hut,
    image_path,
    image_alt,
    gpx_path
)
SELECT
    v.name,
    v.region,
    v.description,
    v.length_km,
    v.elevation_m,
    v.duration_hours,
    v.exposure,
    v.technical,
    v.fitness,
    v.has_hut,
    v.image_path,
    v.image_alt,
    v.gpx_path
FROM (
    VALUES
        (
            'Morskie Oko',
            'Tatry Wysokie',
            'Pętla z Palenicy Białczańskiej czerwonym szlakiem przez Wodogrzmoty Mickiewicza do schroniska PTTK przy Morskim Oku i z powrotem tą samą drogą. Start jest też metą. To najpopularniejsza tatrzańska trasa dolinna: szeroka droga, niska ekspozycja i schronisko na końcu podejścia. Mimo łatwego terenu pętla ma 15,5 km i około 550 m podejścia, więc warto ruszyć wcześnie, zabrać wodę i sprawdzić komunikat TPN. Wstęp do parku jest płatny, a psów na tej trasie prowadzić nie wolno.',
            15.5,
            550,
            4.2,
            'niska',
            1,
            3,
            TRUE,
            '/images/trail-morskie-oko.jpg',
            'Morskie Oko i Mięguszowieckie Szczyty',
            '/gpx/morskie-oko.gpx'
        ),
        (
            'Rysy',
            'Tatry Wysokie',
            'Pętla z Palenicy Białczańskiej przez Wodogrzmoty Mickiewicza, Morskie Oko i Czarny Staw pod Rysami na Rysy (2499 m), najwyższy szczyt w Polsce, i z powrotem do Palenicy. Powyżej Czarnego Stawu są łańcuchy, ekspozycja i stromy teren. Trasa wymaga bardzo dobrej kondycji, pewnego kroku i wczesnego wyjścia: pętla ma 25,5 km, około 1844 m podejścia i blisko 12 godzin marszu. Schronisko przy Morskim Oku pozwala odpocząć, ale nie skraca zejścia. Przed wyjściem sprawdź pogodę, komunikat TOPR i warunki na odcinku szczytowym. Mapa-turystyczna.pl oznacza też możliwe utrudnienia remontowe od 20.07.2026.',
            25.5,
            1844,
            11.7,
            'skrajna',
            5,
            5,
            TRUE,
            '/images/trail-rysy.jpg',
            'Rysy widziane znad Morskiego Oka',
            '/gpx/rysy.gpx'
        ),
        (
            'Giewont',
            'Tatry Zachodnie',
            'Pętla z Kuźnic niebieskim szlakiem przez Kalatówki, Halę Kondratową i Kondracką Przełęcz na Giewont (1894 m) i z powrotem do Kuźnic. Start jest też metą. Do przełęczy teren jest turystyczny, a przy schroniskach można odpocząć. Ostatni odcinek pod krzyż jest jednokierunkowy, z łańcuchami, ekspozycją i częstymi kolejkami. Pętla ma 12,0 km i około 918 m podejścia. Przy mokrej skale, burzy albo tłoku lepiej zawrócić na Kondrackiej Przełęczy. Przed wyjściem sprawdź komunikat TPN.',
            12.0,
            918,
            6.2,
            'wysoka',
            4,
            4,
            TRUE,
            '/images/trail-giewont.jpg',
            'Giewont z krzyżem na szczycie',
            '/gpx/giewont.gpx'
        ),
        (
            'Kasprowy Wierch',
            'Tatry Zachodnie',
            'Pętla z Kuźnic zielonym szlakiem przez Myślenickie Turnie na Kasprowy Wierch (1987 m) i z powrotem do Kuźnic. Start jest też metą. Szlak nie ma łańcuchów, ale jest długi i w górnej części równo stromy: pętla ma 12,9 km i około 986 m podejścia. Na szczycie działa stacja kolejki, to nie jest schronisko PTTK. Zimą odcinek Myślenickie Turnie–Kasprowy jest udostępniony tylko do podejścia, a zejście planuje się kolejką, gdy kursuje. Przed wyjściem sprawdź komunikat TPN, zagrożenie lawinowe i warunki na kopule.',
            12.9,
            986,
            5.5,
            'srednia',
            3,
            4,
            FALSE,
            '/images/trail-kasprowy-wierch.jpg',
            'Kasprowy Wierch i kolej linowa',
            '/gpx/kasprowy-wierch.gpx'
        ),
        (
            'Kościelec',
            'Tatry Wysokie',
            'Pętla z Kuźnic przez schronisko Murowaniec, Czarny Staw Gąsienicowy i przełęcz Karb na Kościelec (2155 m) i z powrotem do Kuźnic. Start jest też metą. Do Czarnego Stawu szlak jest turystyczny, a od Karbu zaczyna się czarny szlak ze skalnym terenem, ekspozycją i miejscami, gdzie trzeba używać rąk. Łańcuchów na tej drodze nie ma. Pętla ma 16,1 km i około 1453 m podejścia. Murowaniec daje możliwość odpoczynku. Przy mokrej skale, wietrze albo braku pewnego kroku lepiej zawrócić na Karbie.',
            16.1,
            1453,
            7.5,
            'wysoka',
            4,
            4,
            TRUE,
            '/images/trail-koscielec.jpg',
            'Kościelec nad Doliną Gąsienicową',
            '/gpx/koscielec.gpx'
        ),
        (
            'Świnica',
            'Tatry Wysokie',
            'Pętla z Kuźnic przez Murowaniec, Zielony Staw Gąsienicowy i Świnicką Przełęcz na Świnicę (2301 m) i z powrotem do Kuźnic. Start jest też metą. Do przełęczy trasa jest długa, ale turystyczna. Powyżej Świnickiej Przełęczy czerwony szlak ma łańcuchy, ekspozycję i skalny teren. Pętla ma 18,1 km, około 1518 m podejścia i ponad 9,5 godziny marszu. To wyjście dla osób z doświadczeniem w Tatrach Wysokich, pewnym krokiem i zapasem czasu. Schronisko Murowaniec pozwala uzupełnić wodę. Przed wyjściem sprawdź pogodę i komunikat TOPR.',
            18.1,
            1518,
            9.6,
            'skrajna',
            5,
            5,
            TRUE,
            '/images/trail-swinica.jpg',
            'Północna ściana Świnicy',
            '/gpx/swinica.gpx'
        ),
        (
            'Zawrat',
            'Tatry Wysokie',
            'Pętla z Kuźnic przez Murowaniec, Czarny Staw Gąsienicowy i Zmarzły Staw na Zawrat (2158 m) i z powrotem tą samą drogą do Kuźnic. Start jest też metą. Zawrat jest początkiem Orlej Perci, ale ta pętla nie wchodzi na grań: po dojściu na przełęcz schodzi się z powrotem do Doliny Gąsienicowej. Na końcowym podejściu są łańcuchy i ekspozycja. Pętla ma 18,0 km i około 1387 m podejścia. Murowaniec daje możliwość odpoczynku. Przy oblodzeniu albo burzy lepiej zawrócić przy Czarnym Stawie.',
            18.0,
            1387,
            8.8,
            'wysoka',
            4,
            4,
            TRUE,
            '/images/trail-zawrat.jpg',
            'Zawrat i Zawratowy Żleb',
            '/gpx/zawrat.gpx'
        ),
        (
            'Nosal',
            'Tatry Zachodnie',
            'Krótka pętla z Kuźnic zielonym szlakiem przez Przełęcz Nosalową na Nosal (1206 m) i z powrotem do Kuźnic. Start jest też metą. Pętla ma 3,1 km i około 244 m podejścia, więc często wybierają ją osoby na pierwsze wyjście z Zakopanego. Ostatni odcinek jest stromy, a ze szczytu widać Zakopane i okoliczne regle. Na trasie nie ma schroniska. Przy oblodzeniu przydadzą się raczki. Wstęp do TPN jest płatny.',
            3.1,
            244,
            1.2,
            'srednia',
            3,
            2,
            FALSE,
            '/images/trail-nosal.jpg',
            'Nosal widziany z grani Kasprowego Wierchu',
            '/gpx/nosal.gpx'
        ),
        (
            'Dolina Kościeliska',
            'Tatry Zachodnie',
            'Pętla z Kir zielonym szlakiem przez Polanę Pisaną do schroniska PTTK na Hali Ornak i z powrotem do Kir. Start jest też metą. To spokojna trasa dolinna z niską ekspozycją, odpowiednia także przy mniejszym doświadczeniu. Pętla ma 11,1 km i około 357 m podejścia. Po drodze mijasz Lodowe Źródło, Skałę Sowę i odejścia do jaskiń. Jaskinia Mroźna jest zamknięta od 1 listopada do 25 kwietnia. Schronisko na Hali Ornak pozwala odpocząć. Wstęp do TPN jest płatny.',
            11.1,
            357,
            3.0,
            'niska',
            1,
            2,
            TRUE,
            '/images/trail-dolina-koscieliska.jpg',
            'Dolina Kościeliska z lotu ptaka',
            '/gpx/dolina-koscieliska.gpx'
        ),
        (
            'Dolina Chochołowska',
            'Tatry Zachodnie',
            'Pętla z Siwej Polany zielonym szlakiem przez Polanę Huciska do schroniska PTTK na Polanie Chochołowskiej i z powrotem do Siwej Polany. Start jest też metą. To najdłuższa dolina polskich Tatr i jedna z najłatwiejszych tras: pętla ma 12,6 km, około 321 m podejścia i niską ekspozycję. Szlak zielony w Dolinie Chochołowskiej jest udostępniony do wędrówek z psami. Schronisko na polanie pozwala odpocząć. Wiosną dolina jest znana z krokusów, ale i wtedy warto sprawdzić komunikat TPN oraz stan ścieżki.',
            12.6,
            321,
            3.8,
            'niska',
            1,
            2,
            TRUE,
            '/images/trail-dolina-chocholowska.jpg',
            'Dolina Chochołowska z lotu ptaka',
            '/gpx/dolina-chocholowska.gpx'
        )
) AS v(
    name,
    region,
    description,
    length_km,
    elevation_m,
    duration_hours,
    exposure,
    technical,
    fitness,
    has_hut,
    image_path,
    image_alt,
    gpx_path
)
WHERE NOT EXISTS (
    SELECT 1 FROM trails t WHERE t.name = v.name
);

UPDATE trails t
SET gpx_path = v.gpx_path
FROM (
    VALUES
        ('Morskie Oko', '/gpx/morskie-oko.gpx'),
        ('Rysy', '/gpx/rysy.gpx'),
        ('Giewont', '/gpx/giewont.gpx'),
        ('Kasprowy Wierch', '/gpx/kasprowy-wierch.gpx'),
        ('Kościelec', '/gpx/koscielec.gpx'),
        ('Świnica', '/gpx/swinica.gpx'),
        ('Zawrat', '/gpx/zawrat.gpx'),
        ('Nosal', '/gpx/nosal.gpx'),
        ('Dolina Kościeliska', '/gpx/dolina-koscieliska.gpx'),
        ('Dolina Chochołowska', '/gpx/dolina-chocholowska.gpx')
) AS v(name, gpx_path)
WHERE t.name = v.name
  AND (t.gpx_path IS NULL OR t.gpx_path = '');

UPDATE trails t
SET
    image_path = v.image_path,
    image_alt = v.image_alt
FROM (
    VALUES
        ('Morskie Oko', '/images/trail-morskie-oko.jpg', 'Morskie Oko i Mięguszowieckie Szczyty'),
        ('Rysy', '/images/trail-rysy.jpg', 'Rysy widziane znad Morskiego Oka'),
        ('Giewont', '/images/trail-giewont.jpg', 'Giewont z krzyżem na szczycie'),
        ('Kasprowy Wierch', '/images/trail-kasprowy-wierch.jpg', 'Kasprowy Wierch i kolej linowa'),
        ('Kościelec', '/images/trail-koscielec.jpg', 'Kościelec nad Doliną Gąsienicową'),
        ('Świnica', '/images/trail-swinica.jpg', 'Północna ściana Świnicy'),
        ('Zawrat', '/images/trail-zawrat.jpg', 'Zawrat i Zawratowy Żleb'),
        ('Nosal', '/images/trail-nosal.jpg', 'Nosal widziany z grani Kasprowego Wierchu'),
        ('Dolina Kościeliska', '/images/trail-dolina-koscieliska.jpg', 'Dolina Kościeliska z lotu ptaka'),
        ('Dolina Chochołowska', '/images/trail-dolina-chocholowska.jpg', 'Dolina Chochołowska z lotu ptaka')
) AS v(name, image_path, image_alt)
WHERE t.name = v.name
  AND (t.image_path IS NULL OR t.image_path = '');

DELETE FROM trail_waypoints
WHERE trail_id IN (
    SELECT id FROM trails WHERE name IN (
        'Morskie Oko',
        'Rysy',
        'Giewont',
        'Kasprowy Wierch',
        'Kościelec',
        'Świnica',
        'Zawrat',
        'Nosal',
        'Dolina Kościeliska',
        'Dolina Chochołowska'
    )
);

INSERT INTO trail_waypoints (trail_id, name, latitude, longitude, elevation_m, sort_order)
SELECT t.id, v.name, v.latitude, v.longitude, v.elevation_m, v.sort_order
FROM trails t
JOIN (
    VALUES
        ('Morskie Oko', 'Palenica Białczańska', 49.254544, 20.102976, 984, 1),
        ('Morskie Oko', 'Wodogrzmoty Mickiewicza', 49.233972, 20.087790, 1100, 2),
        ('Morskie Oko', 'Schronisko PTTK przy Morskim Oku', 49.201411, 20.070810, 1406, 3),
        ('Morskie Oko', 'Palenica Białczańska', 49.254544, 20.102976, 984, 4),
        ('Rysy', 'Palenica Białczańska', 49.254544, 20.102976, 984, 1),
        ('Rysy', 'Wodogrzmoty Mickiewicza', 49.233972, 20.087790, 1100, 2),
        ('Rysy', 'Morskie Oko', 49.201182, 20.070832, 1400, 3),
        ('Rysy', 'Czarny Staw pod Rysami', 49.190374, 20.073700, 1583, 4),
        ('Rysy', 'Rysy', 49.179575, 20.088108, 2499, 5),
        ('Rysy', 'Palenica Białczańska', 49.254544, 20.102976, 984, 6),
        ('Giewont', 'Kuźnice', 49.269497, 19.980521, 1025, 1),
        ('Giewont', 'Hotel Górski PTTK Kalatówki', 49.259452, 19.966593, 1196, 2),
        ('Giewont', 'Schronisko PTTK na Hali Kondratowej', 49.249647, 19.951727, 1333, 3),
        ('Giewont', 'Kondracka Przełęcz', 49.246364, 19.932341, 1725, 4),
        ('Giewont', 'Giewont', 49.251005, 19.934084, 1894, 5),
        ('Giewont', 'Kuźnice', 49.269497, 19.980521, 1025, 6),
        ('Kasprowy Wierch', 'Kuźnice', 49.269497, 19.980521, 1025, 1),
        ('Kasprowy Wierch', 'Myślenickie Turnie', 49.251744, 19.974174, 1360, 2),
        ('Kasprowy Wierch', 'Kasprowy Wierch', 49.232370, 19.981656, 1987, 3),
        ('Kasprowy Wierch', 'Kuźnice', 49.269497, 19.980521, 1025, 4),
        ('Kościelec', 'Kuźnice', 49.269497, 19.980521, 1025, 1),
        ('Kościelec', 'Schronisko PTTK Murowaniec', 49.243273, 20.006932, 1500, 2),
        ('Kościelec', 'Czarny Staw Gąsienicowy', 49.232708, 20.014626, 1628, 3),
        ('Kościelec', 'Karb', 49.228811, 20.011708, 1853, 4),
        ('Kościelec', 'Kościelec', 49.225179, 20.014583, 2155, 5),
        ('Kościelec', 'Kuźnice', 49.269497, 19.980521, 1025, 6),
        ('Świnica', 'Kuźnice', 49.269497, 19.980521, 1025, 1),
        ('Świnica', 'Schronisko PTTK Murowaniec', 49.243273, 20.006932, 1500, 2),
        ('Świnica', 'Zielony Staw Gąsienicowy', 49.227815, 20.002395, 1698, 3),
        ('Świnica', 'Świnicka Przełęcz', 49.220934, 20.003782, 2051, 4),
        ('Świnica', 'Świnica', 49.219421, 20.009306, 2301, 5),
        ('Świnica', 'Kuźnice', 49.269497, 19.980521, 1025, 6),
        ('Zawrat', 'Kuźnice', 49.269497, 19.980521, 1025, 1),
        ('Zawrat', 'Schronisko PTTK Murowaniec', 49.243273, 20.006932, 1500, 2),
        ('Zawrat', 'Czarny Staw Gąsienicowy', 49.232708, 20.014626, 1628, 3),
        ('Zawrat', 'Zawrat', 49.219088, 20.016392, 2158, 4),
        ('Zawrat', 'Kuźnice', 49.269497, 19.980521, 1025, 5),
        ('Nosal', 'Kuźnice', 49.269497, 19.980521, 1025, 1),
        ('Nosal', 'Przełęcz Nosalowa', 49.272937, 19.991448, 1103, 2),
        ('Nosal', 'Nosal', 49.276484, 19.989609, 1206, 3),
        ('Nosal', 'Kuźnice', 49.269497, 19.980521, 1025, 4),
        ('Dolina Kościeliska', 'Kiry', 49.275474, 19.868932, 935, 1),
        ('Dolina Kościeliska', 'Polana Pisana', 49.242555, 19.863682, 1018, 2),
        ('Dolina Kościeliska', 'Schronisko PTTK na Hali Ornak', 49.228942, 19.858810, 1108, 3),
        ('Dolina Kościeliska', 'Kiry', 49.275474, 19.868932, 935, 4),
        ('Dolina Chochołowska', 'Siwa Polana', 49.276658, 19.831387, 944, 1),
        ('Dolina Chochołowska', 'Polana Huciska', 49.259623, 19.815546, 984, 2),
        ('Dolina Chochołowska', 'Schronisko PTTK na Polanie Chochołowskiej', 49.236521, 19.788535, 1148, 3),
        ('Dolina Chochołowska', 'Siwa Polana', 49.276658, 19.831387, 944, 4)
) AS v(trail_name, name, latitude, longitude, elevation_m, sort_order)
    ON t.name = v.trail_name;

-- >>> database/13-seed-szpiglas-and-cruxes.sql
-- Szpiglasowy Wierch oraz cruxy na wybranych szlakach.
-- Parametry pętli Szpiglasowego: mapa-turystyczna.pl, stan na 30.12.2026.
-- Długość, przewyższenie i czas dotyczą przejścia w dwie strony: start jest też metą.

INSERT INTO trails (
    name,
    region,
    description,
    length_km,
    elevation_m,
    duration_hours,
    exposure,
    technical,
    fitness,
    has_hut,
    image_path,
    image_alt,
    gpx_path
)
SELECT
    v.name,
    v.region,
    v.description,
    v.length_km,
    v.elevation_m,
    v.duration_hours,
    v.exposure,
    v.technical,
    v.fitness,
    v.has_hut,
    v.image_path,
    v.image_alt,
    v.gpx_path
FROM (
    VALUES
        (
            'Szpiglasowy Wierch',
            'Tatry Wysokie',
            'Pętla z Palenicy Białczańskiej przez Wodogrzmoty Mickiewicza, Dolinę Roztoki, Siklawę i schronisko PTTK w Dolinie Pięciu Stawów Polskich na Szpiglasową Przełęcz i Szpiglasowy Wierch (2172 m), z powrotem tą samą drogą. Start jest też metą. Do schroniska trasa jest długa, ale turystyczna. Pod Szpiglasową Przełęczą żółty szlak robi się stromy i ma łańcuchy. Pętla ma 25,1 km, około 1442 m podejścia i około 10,5 godziny marszu. Schronisko w Dolinie Pięciu Stawów pozwala odpocząć przed łańcuchami i po zejściu z przełęczy. Przed wyjściem sprawdź pogodę, komunikat TPN i czy żółty szlak nie jest oblodzony.',
            25.1,
            1442,
            10.5,
            'wysoka',
            4,
            5,
            TRUE,
            '/images/trail-szpiglasowy-wierch.jpg',
            'Szpiglasowa Przełęcz i Szpiglasowy Wierch znad Doliny Pięciu Stawów',
            '/gpx/szpiglasowy-wierch.gpx'
        )
) AS v(
    name,
    region,
    description,
    length_km,
    elevation_m,
    duration_hours,
    exposure,
    technical,
    fitness,
    has_hut,
    image_path,
    image_alt,
    gpx_path
)
WHERE NOT EXISTS (
    SELECT 1 FROM trails t WHERE t.name = v.name
);

UPDATE trails t
SET gpx_path = '/gpx/szpiglasowy-wierch.gpx'
WHERE t.name = 'Szpiglasowy Wierch'
  AND (t.gpx_path IS NULL OR t.gpx_path = '');

UPDATE trails t
SET
    image_path = '/images/trail-szpiglasowy-wierch.jpg',
    image_alt = 'Szpiglasowa Przełęcz i Szpiglasowy Wierch znad Doliny Pięciu Stawów'
WHERE t.name = 'Szpiglasowy Wierch'
  AND (t.image_path IS NULL OR t.image_path = '');

DELETE FROM trail_waypoints
WHERE trail_id IN (
    SELECT id FROM trails WHERE name = 'Szpiglasowy Wierch'
);

INSERT INTO trail_waypoints (trail_id, name, latitude, longitude, elevation_m, sort_order)
SELECT t.id, v.name, v.latitude, v.longitude, v.elevation_m, v.sort_order
FROM trails t
JOIN (
    VALUES
        ('Szpiglasowy Wierch', 'Palenica Białczańska', 49.254544, 20.102976, 984, 1),
        ('Szpiglasowy Wierch', 'Wodogrzmoty Mickiewicza', 49.233972, 20.087790, 1100, 2),
        ('Szpiglasowy Wierch', 'Siklawa', 49.212372, 20.042302, 1666, 3),
        ('Szpiglasowy Wierch', 'Schronisko PTTK w Dolinie Pięciu Stawów Polskich', 49.213583, 20.048490, 1672, 4),
        ('Szpiglasowy Wierch', 'Szpiglasowa Przełęcz', 49.197857, 20.042199, 2110, 5),
        ('Szpiglasowy Wierch', 'Szpiglasowy Wierch', 49.197291, 20.040106, 2172, 6),
        ('Szpiglasowy Wierch', 'Palenica Białczańska', 49.254544, 20.102976, 984, 7)
) AS v(trail_name, name, latitude, longitude, elevation_m, sort_order)
    ON t.name = v.trail_name;

INSERT INTO cruxes (trail_id, name, description, sort_order, image_path)
SELECT t.id, v.name, v.description, v.sort_order, v.image_path
FROM trails t
JOIN (
    VALUES
        (
            'Szpiglasowy Wierch',
            'Łańcuchy pod Szpiglasową Przełęczą',
            'Ostatni odcinek żółtego szlaku z Doliny Pięciu Stawów Polskich na Szpiglasową Przełęcz jest stromy i ubezpieczony łańcuchami. Ścieżka trawersuje skalny teren, a przy mokrej albo kruchej skale łatwo o poślizg. Idź pojedynczo, trzymaj się ubezpieczeń i nie wyprzedzaj w najwęższym miejscu. Przy oblodzeniu, burzy albo długiej kolejce lepiej zawrócić do schroniska w Dolinie Pięciu Stawów.',
            1,
            '/images/crux-szpiglas-lancuchy.jpg'
        ),
        (
            'Rysy',
            'Przełączka pod Rysami',
            'Powyżej Buli pod Rysami czerwony szlak wchodzi w długi odcinek łańcuchów. Najwęziej i najbardziej tłoczno jest na Przełączce pod Rysami, tuż pod szczytem. Ekspozycja jest duża, a z góry mogą spadać kamienie. Idź spokojnie, nie wyprzedzaj na łańcuchach i przy burzy albo oblodzeniu zawróć. To najtrudniejszy fragment polskiego wejścia na Rysy.',
            1,
            '/images/crux-rysy-przelaczka.jpg'
        ),
        (
            'Kościelec',
            'Płyty od Karbu na Kościelec',
            'Czarny szlak z przełęczy Karb na Kościelec nie ma łańcuchów ani klamer. Trzeba iść po stromych granitowych płytach, miejscami z użyciem rąk, i pokonać skalny próg pod szczytem. Ekspozycja pojawia się przy krawędzi stoku i tuż pod wierzchołkiem. Przy mokrej albo oblodzonej skale ten odcinek jest bardzo niebezpieczny. Jeśli nie czujesz się pewnie, zostań na Karbie.',
            1,
            '/images/crux-koscielec-plyty.jpg'
        ),
        (
            'Świnica',
            'Żleb Blatona i Wrótka',
            'Powyżej Świnickiej Przełęczy czerwony szlak ma łańcuchy. Najtrudniejszy fragment to trawers Żlebu Blatona i przejście przez Wrótka: jest wąsko i stromo, a żleb urywa się poniżej ścieżki. Trzymaj się łańcuchów i nie zatrzymuj się w najwęższym miejscu. Przy śniegu, mokrej skale albo kolejce lepiej zawrócić na Świnicką Przełęcz.',
            1,
            '/images/crux-swinica-szlak.jpg'
        ),
        (
            'Giewont',
            'Łańcuchy na kopule Giewontu',
            'Ostatni odcinek pod krzyż na Giewoncie jest jednokierunkowy i ubezpieczony łańcuchami oraz klamrami. Wejście i zejście idą osobnymi nitkami, przeciwnie do ruchu wskazówek zegara. W sezonie tworzą się kolejki, a przy mokrej skale łańcuchy są śliskie. Przy burzy, oblodzeniu albo tłoku lepiej zawrócić na Kondrackiej Przełęczy.',
            1,
            '/images/crux-giewont-lancuchy.jpg'
        ),
        (
            'Zawrat',
            'Łańcuchy w Żlebie Zawratowym',
            'Niebieski szlak z Hali Gąsienicowej na Zawrat powyżej Zmarzłego Stawu wchodzi w stromy Żleb Zawratowy z łańcuchami, klamrami i miejscami z drabinkami. Teren jest kruchy, a śnieg potrafi zalegać do lata. Idź ostrożnie, bo z góry spadają kamienie. Przy oblodzeniu albo burzy zawróć przy Czarnym Stawie Gąsienicowym.',
            1,
            '/images/crux-zawrat-zleb.jpg'
        )
) AS v(trail_name, name, description, sort_order, image_path)
    ON t.name = v.trail_name
WHERE NOT EXISTS (
    SELECT 1
    FROM cruxes c
    WHERE c.trail_id = t.id
      AND c.name = v.name
);

INSERT INTO crux_media (crux_id, kind, path, alt, sort_order)
SELECT c.id, v.kind, v.path, v.alt, v.sort_order
FROM cruxes c
JOIN trails t ON t.id = c.trail_id
JOIN (
    VALUES
        ('Szpiglasowy Wierch', 'Łańcuchy pod Szpiglasową Przełęczą', 'main_image', '/images/crux-szpiglas-lancuchy.jpg', 'Łańcuchy na żółtym szlaku z Doliny Pięciu Stawów na Szpiglasową Przełęcz. Fot. ŁukaszWu, CC BY 3.0', 1),
        ('Szpiglasowy Wierch', 'Łańcuchy pod Szpiglasową Przełęczą', 'gallery_image', '/images/crux-szpiglas-lancuchy-2.jpg', 'Ubezpieczony odcinek pod Szpiglasową Przełęczą. Fot. Aneta Pawska, CC BY 3.0', 1),
        ('Rysy', 'Przełączka pod Rysami', 'main_image', '/images/crux-rysy-przelaczka.jpg', 'Szlak na Rysy i Niżnie Rysy, widok z wierzchołka. Fot. Krzysztof Dudzik-Górnicki, CC BY-SA 3.0', 1),
        ('Rysy', 'Przełączka pod Rysami', 'gallery_image', '/images/crux-rysy-spod-szczytu.jpg', 'Północny wierzchołek Rysów ze szlaku. Fot. Krzysztof Dudzik-Górnicki, CC BY-SA 3.0', 1),
        ('Kościelec', 'Płyty od Karbu na Kościelec', 'main_image', '/images/crux-koscielec-plyty.jpg', 'Skalny odcinek pod szczytem Kościelca. Fot. kallerna, CC BY-SA 4.0', 1),
        ('Kościelec', 'Płyty od Karbu na Kościelec', 'gallery_image', '/images/crux-koscielec-karb.jpg', 'Kościelec i przełęcz Karb. Fot. Krzysztof Dudzik-Górnicki, CC BY 3.0', 1),
        ('Świnica', 'Żleb Blatona i Wrótka', 'main_image', '/images/crux-swinica-szlak.jpg', 'Skalny szlak na Świnicę. Fot. Tomasz Józefczak, CC BY-SA 3.0', 1),
        ('Świnica', 'Żleb Blatona i Wrótka', 'gallery_image', '/images/crux-swinica-szczyt.jpg', 'Zejście ze szczytu Świnicy w stronę Doliny Pięciu Stawów. Fot. Vavrik, domena publiczna', 1),
        ('Giewont', 'Łańcuchy na kopule Giewontu', 'main_image', '/images/crux-giewont-lancuchy.jpg', 'Łańcuch na szlaku na Giewont. Fot. AlexGro, CC BY-SA 4.0', 1),
        ('Giewont', 'Łańcuchy na kopule Giewontu', 'gallery_image', '/images/crux-giewont-rozejscie.jpg', 'Rozejście jednokierunkowych szlaków pod szczytem Giewontu. Fot. Cybularny, CC0', 1),
        ('Zawrat', 'Łańcuchy w Żlebie Zawratowym', 'main_image', '/images/crux-zawrat-zleb.jpg', 'Niebieski szlak na Zawrat od Hali Gąsienicowej. Fot. SkyMaja, CC BY-SA 4.0', 1),
        ('Zawrat', 'Łańcuchy w Żlebie Zawratowym', 'gallery_image', '/images/crux-zawrat-zleb-2.jpg', 'Zmarzły Staw Gąsienicowy, Zawratowy Żleb i Zawrat. Fot. Jerzy Opioła, CC BY-SA 4.0', 1)
) AS v(trail_name, crux_name, kind, path, alt, sort_order)
    ON t.name = v.trail_name
   AND c.name = v.crux_name
WHERE NOT EXISTS (
    SELECT 1
    FROM crux_media m
    WHERE m.crux_id = c.id
      AND m.path = v.path
);

-- >>> database/14-crux-youtube-video.sql
ALTER TABLE crux_media
    ADD COLUMN IF NOT EXISTS start_seconds INTEGER NULL,
    ADD COLUMN IF NOT EXISTS end_seconds INTEGER NULL;

ALTER TABLE crux_media
    DROP CONSTRAINT IF EXISTS crux_media_start_seconds_check,
    DROP CONSTRAINT IF EXISTS crux_media_end_seconds_check,
    DROP CONSTRAINT IF EXISTS crux_media_video_range_check;

ALTER TABLE crux_media
    ADD CONSTRAINT crux_media_start_seconds_check
        CHECK (start_seconds IS NULL OR start_seconds >= 0),
    ADD CONSTRAINT crux_media_end_seconds_check
        CHECK (end_seconds IS NULL OR end_seconds >= 0),
    ADD CONSTRAINT crux_media_video_range_check
        CHECK (
            start_seconds IS NULL
            OR end_seconds IS NULL
            OR end_seconds > start_seconds
        );

CREATE UNIQUE INDEX IF NOT EXISTS crux_media_one_video_idx
    ON crux_media (crux_id)
    WHERE kind = 'video';

-- >>> database/15-description-en.sql
ALTER TABLE trails
    ADD COLUMN IF NOT EXISTS description_en TEXT NULL;

ALTER TABLE cruxes
    ADD COLUMN IF NOT EXISTS description_en TEXT NULL;

UPDATE trails SET description_en = 'Orla Perć is a High Tatra ridge between Zawrat and Kozi Wierch. The route is short but very demanding: a narrow path, exposure on both sides, chains and ladders. It is not suitable as a first trip into the High Tatras. Before you start, check the weather, the TOPR bulletin, and whether you have a sure step and no fear of heights. Queues form easily on the key sections, so it is worth starting early. If a storm, ice or fatigue appears, descend by the nearest exit instead of continuing along the ridge.'
WHERE id = 1;

UPDATE trails SET description_en = 'Czerwone Wierchy is a long ridge in the Western Tatras with wide views of the High Tatras and calmer terrain than Orla Perć. The route needs good fitness because the distance and elevation gain are large, but the technical difficulties are moderate. The most attention is needed when the weather changes: the ridge is exposed, and wind and fog quickly change the conditions. It is a good choice for people who want a full-day hike without chains at every step.'
WHERE id = 2;

UPDATE trails SET description_en = 'The Valley of Five Polish Lakes is a calmer valley route with views of the lakes and a shelter on the way. The gradient is gentler than on the ridges and the exposure is low, so people with less experience often choose it. Even so, the distance and altitude still require spare energy, warm clothing and a weather check. The shelter gives a chance to rest, but it does not replace your own plan to descend before dusk.'
WHERE id = 3;

UPDATE trails SET description_en = 'A loop from Palenica Białczańska on the red trail through Wodogrzmoty Mickiewicza to the PTTK shelter at Morskie Oko and back the same way. The start is also the finish. This is the most popular Tatra valley route: a wide path, low exposure and a shelter at the end of the climb. Despite the easy terrain the loop is 15.5 km with about 550 m of ascent, so it is worth starting early, taking water and checking the TPN bulletin. Park entry is paid, and dogs are not allowed on this route.'
WHERE id = 9;

UPDATE trails SET description_en = 'A loop from Kuźnice through Murowaniec, Zielony Staw Gąsienicowy and Świnicka Przełęcz to Świnica (2301 m) and back to Kuźnice. The start is also the finish. As far as the pass the route is long but touristic. Above Świnicka Przełęcz the red trail has chains, exposure and rocky terrain. The loop is 18.1 km, with about 1518 m of ascent and more than 9.5 hours of walking. This is a trip for people with High Tatra experience, a sure step and spare time. The Murowaniec shelter lets you refill water. Before you start, check the weather and the TOPR bulletin.'
WHERE id = 10;

UPDATE trails SET description_en = 'A short loop from Kuźnice on the green trail through Przełęcz Nosalowa to Nosal (1206 m) and back to Kuźnice. The start is also the finish. The loop is 3.1 km with about 244 m of ascent, so people often choose it for a first outing from Zakopane. The last section is steep, and from the summit you can see Zakopane and the nearby foothills. There is no shelter on the route. In icy conditions, traction aids are useful. Entry to TPN is paid.'
WHERE id = 11;

UPDATE trails SET description_en = 'A loop from Palenica Białczańska through Wodogrzmoty Mickiewicza, Morskie Oko and Czarny Staw pod Rysami to Rysy (2499 m), the highest peak in Poland, and back to Palenica. Above Czarny Staw there are chains, exposure and steep terrain. The route needs very good fitness, a sure step and an early start: the loop is 25.5 km, with about 1844 m of ascent and nearly 12 hours of walking. The shelter at Morskie Oko lets you rest, but it does not shorten the descent. Before you start, check the weather, the TOPR bulletin and conditions on the summit section. Mapa-turystyczna.pl also marks possible repair restrictions from 20.07.2026.'
WHERE id = 12;

UPDATE trails SET description_en = 'A loop from Kuźnice on the green trail through Myślenickie Turnie to Kasprowy Wierch (1987 m) and back to Kuźnice. The start is also the finish. The trail has no chains, but it is long and steadily steep in the upper part: the loop is 12.9 km with about 986 m of ascent. A cable-car station operates on the summit; it is not a PTTK shelter. In winter the Myślenickie Turnie–Kasprowy section is open only for ascent, and the descent is planned by cable car when it runs. Before you start, check the TPN bulletin, avalanche danger and conditions on the summit dome.'
WHERE id = 13;

UPDATE trails SET description_en = 'A loop from Kuźnice through the Murowaniec shelter, Czarny Staw Gąsienicowy and the Karb pass to Kościelec (2155 m) and back to Kuźnice. The start is also the finish. As far as Czarny Staw the trail is touristic, and from Karb a black trail begins with rocky terrain, exposure and places where you need to use your hands. There are no chains on this route. The loop is 16.1 km with about 1453 m of ascent. Murowaniec gives a chance to rest. On wet rock, in wind or without a sure step, it is better to turn back at Karb.'
WHERE id = 14;

UPDATE trails SET description_en = 'A loop from Kiry on the green trail through Polana Pisana to the PTTK shelter on Hala Ornak and back to Kiry. The start is also the finish. This is a calm valley route with low exposure, suitable also with less experience. The loop is 11.1 km with about 357 m of ascent. On the way you pass Lodowe Źródło, Skała Sowa and paths to caves. Jaskinia Mroźna is closed from 1 November to 25 April. The shelter on Hala Ornak lets you rest. Entry to TPN is paid.'
WHERE id = 15;

UPDATE trails SET description_en = 'A loop from Kuźnice on the blue trail through Kalatówki, Hala Kondratowa and Kondracka Przełęcz to Giewont (1894 m) and back to Kuźnice. The start is also the finish. As far as the pass the terrain is touristic, and you can rest at the shelters. The last section to the cross is one-way, with chains, exposure and frequent queues. The loop is 12.0 km with about 918 m of ascent. On wet rock, in a storm or in a crowd, it is better to turn back at Kondracka Przełęcz. Before you start, check the TPN bulletin.'
WHERE id = 16;

UPDATE trails SET description_en = 'A loop from Kuźnice through Murowaniec, Czarny Staw Gąsienicowy and Zmarzły Staw to Zawrat (2158 m) and back the same way to Kuźnice. The start is also the finish. Zawrat is the start of Orla Perć, but this loop does not enter the ridge: after reaching the pass you descend back to Dolina Gąsienicowa. The final climb has chains and exposure. The loop is 18.0 km with about 1387 m of ascent. Murowaniec gives a chance to rest. In ice or a storm it is better to turn back at Czarny Staw.'
WHERE id = 17;

UPDATE trails SET description_en = 'A loop from Siwa Polana on the green trail through Polana Huciska to the PTTK shelter on Polana Chochołowska and back to Siwa Polana. The start is also the finish. This is the longest valley in the Polish Tatras and one of the easiest routes: the loop is 12.6 km, with about 321 m of ascent and low exposure. The green trail in Dolina Chochołowska is open for walks with dogs. The shelter on the meadow lets you rest. In spring the valley is known for crocuses, but even then it is worth checking the TPN bulletin and the state of the path.'
WHERE id = 18;

UPDATE trails SET description_en = 'A loop from Palenica Białczańska through Wodogrzmoty Mickiewicza, Dolina Roztoki, Siklawa and the PTTK shelter in the Valley of Five Polish Lakes to Szpiglasowa Przełęcz and Szpiglasowy Wierch (2172 m), returning the same way. The start is also the finish. As far as the shelter the route is long but touristic. Below Szpiglasowa Przełęcz the yellow trail becomes steep and has chains. The loop is 25.1 km, with about 1442 m of ascent and about 10.5 hours of walking. The shelter in the Valley of Five Polish Lakes lets you rest before the chains and after descending from the pass. Before you start, check the weather, the TPN bulletin and whether the yellow trail is icy.'
WHERE id = 19;

UPDATE cruxes SET description_en = 'A steep chimney with chains and, in places, a ladder. Walk one at a time, hold the protection and do not overtake blindly. On wet rock or in a queue it is better to wait or turn back, because a fall from this place is very dangerous.'
WHERE id = 1;

UPDATE cruxes SET description_en = 'A narrow, exposed ridge section beyond Kozie Czuby. The path runs close to the drop, and there are few holds. Walk slowly, watch your feet and do not stop for photos in the narrowest place. In strong wind it is better to skip this section.'
WHERE id = 2;

UPDATE cruxes SET description_en = 'A steep gully with exposure and protection. Descent or ascent needs sure footing, because scree and wet rock quickly take away grip. Use the chains and do not descend the gully in a hurry, especially when other hikers are below.'
WHERE id = 3;

UPDATE cruxes SET description_en = 'Above Świnicka Przełęcz the red trail has chains. The hardest fragment is the traverse of Żleb Blatona and the passage through Wrótka: it is narrow and steep, and the gully drops away below the path. Hold the chains and do not stop in the narrowest place. In snow, on wet rock or in a queue it is better to turn back at Świnicka Przełęcz.'
WHERE id = 7;

UPDATE cruxes SET description_en = 'Above Bula pod Rysami the red trail enters a long chain section. The narrowest and most crowded place is Przełączka pod Rysami, just below the summit. Exposure is high, and stones can fall from above. Walk calmly, do not overtake on the chains, and turn back in a storm or on ice. This is the hardest fragment of the Polish ascent of Rysy.'
WHERE id = 8;

UPDATE cruxes SET description_en = 'The black trail from the Karb pass to Kościelec has no chains or staples. You walk on steep granite slabs, using your hands in places, and climb a rocky step below the summit. Exposure appears at the edge of the slope and just below the top. On wet or icy rock this section is very dangerous. If you do not feel sure, stay at Karb.'
WHERE id = 9;

UPDATE cruxes SET description_en = 'The last section to the cross on Giewont is one-way and protected with chains and staples. Ascent and descent use separate lines, anticlockwise. In season queues form, and on wet rock the chains are slippery. In a storm, on ice or in a crowd it is better to turn back at Kondracka Przełęcz.'
WHERE id = 10;

UPDATE cruxes SET description_en = 'The blue trail from Hala Gąsienicowa to Zawrat above Zmarzły Staw enters the steep Żleb Zawratowy with chains, staples and, in places, ladders. The terrain is loose, and snow can linger until summer. Walk carefully, because stones fall from above. In ice or a storm turn back at Czarny Staw Gąsienicowy.'
WHERE id = 11;

UPDATE cruxes SET description_en = 'The last section of the yellow trail from the Valley of Five Polish Lakes to Szpiglasowa Przełęcz is steep and protected with chains. The path traverses rocky terrain, and on wet or loose rock a slip is easy. Walk one at a time, hold the protection and do not overtake in the narrowest place. In ice, a storm or a long queue it is better to turn back to the shelter in the Valley of Five Polish Lakes.'
WHERE id = 12;


