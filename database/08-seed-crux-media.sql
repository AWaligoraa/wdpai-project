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
