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
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT crux_media_crux_id_fkey
        FOREIGN KEY (crux_id) REFERENCES cruxes (id) ON DELETE CASCADE,
    CONSTRAINT crux_media_kind_check
        CHECK (kind IN ('main_image', 'gallery_image', 'video')),
    CONSTRAINT crux_media_sort_order_check
        CHECK (sort_order >= 1)
);

CREATE INDEX IF NOT EXISTS crux_media_crux_id_idx ON crux_media (crux_id);
CREATE INDEX IF NOT EXISTS crux_media_crux_id_kind_idx ON crux_media (crux_id, kind, sort_order);

CREATE UNIQUE INDEX IF NOT EXISTS crux_media_one_main_image_idx
    ON crux_media (crux_id)
    WHERE kind = 'main_image';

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

