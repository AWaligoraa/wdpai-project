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
