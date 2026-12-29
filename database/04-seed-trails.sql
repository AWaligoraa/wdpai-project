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
        'Szlak prowadzący granią. Po drodze są miejsca wymagające uwagi: ekspozycja, łańcuchy i strome odcinki.',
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
        'Popularna trasa z szerokimi widokami i umiarkowaną ekspozycją.',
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
        'Trasa dolinna ze schroniskiem po drodze i łagodniejszym profilem trudności.',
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
    (1, 'Komin na Kozią Przełęcz', 'Strome miejsce z łańcuchami. Przejście wymaga uwagi i pewnego kroku.', 1, '/images/crux-komin-lancuchy.jpg'),
    (1, 'Grań za Kozimi Czubami', 'Eksponowany odcinek grani wymagający koncentracji.', 2, '/images/crux-gran-kozie-czuby.jpg'),
    (1, 'Żleb Kulczyńskiego', 'Stromy żleb z ekspozycją i ubezpieczeniami.', 3, '/images/crux-zleb-kulczynskiego.jpg');

INSERT INTO crux_media (crux_id, kind, path, alt, sort_order) VALUES
    (1, 'main_image', '/images/crux-komin-lancuchy.jpg', 'Komin z łańcuchami na Orlej Perci. Fot. Tomasz O., domena publiczna', 1),
    (1, 'gallery_image', '/images/crux-komin-drabinka.jpg', 'Drabinka nad Kozią Przełęczą. Fot. Mychaus, CC BY-SA 2.5', 1),
    (2, 'main_image', '/images/crux-gran-kozie-czuby.jpg', 'Kozie Czuby z Koziego Wierchu. Fot. Tomasz O., domena publiczna', 1),
    (2, 'gallery_image', '/images/crux-gran-orla-perc.jpg', 'Początek Orlej Perci przy Zawracie. Fot. SkyMaja, CC BY-SA 4.0', 1),
    (3, 'main_image', '/images/crux-zleb-kulczynskiego.jpg', 'Rysa Zaruskiego przy Żlebie Kulczyńskiego. Fot. Jerzy Opioła, CC BY-SA 4.0', 1),
    (3, 'gallery_image', '/images/crux-zleb-kozia-dolinka.jpg', 'Kozia Dolinka z Kościelca. Fot. Krzysztof Dudzik-Górnicki, CC BY 3.0', 1);
