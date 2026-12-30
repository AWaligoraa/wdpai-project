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
