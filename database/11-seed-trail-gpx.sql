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
