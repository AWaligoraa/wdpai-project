-- English trail and crux descriptions for the PL/EN interface.
-- Safe to run on an existing database.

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
