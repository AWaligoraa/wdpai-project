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

INSERT INTO crux_media (crux_id, kind, path, alt, sort_order) VALUES
    (1, 'main_image', '/images/crux-komin-lancuchy.jpg', 'Komin z łańcuchami na Orlej Perci. Fot. Tomasz O., domena publiczna', 1),
    (1, 'gallery_image', '/images/crux-komin-drabinka.jpg', 'Drabinka nad Kozią Przełęczą. Fot. Mychaus, CC BY-SA 2.5', 1),
    (2, 'main_image', '/images/crux-gran-kozie-czuby.jpg', 'Kozie Czuby z Koziego Wierchu. Fot. Tomasz O., domena publiczna', 1),
    (2, 'gallery_image', '/images/crux-gran-orla-perc.jpg', 'Początek Orlej Perci przy Zawracie. Fot. SkyMaja, CC BY-SA 4.0', 1),
    (3, 'main_image', '/images/crux-zleb-kulczynskiego.jpg', 'Rysa Zaruskiego przy Żlebie Kulczyńskiego. Fot. Jerzy Opioła, CC BY-SA 4.0', 1),
    (3, 'gallery_image', '/images/crux-zleb-kozia-dolinka.jpg', 'Kozia Dolinka z Kościelca. Fot. Krzysztof Dudzik-Górnicki, CC BY 3.0', 1);
