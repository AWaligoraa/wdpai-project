<?php
$lengthLabel = str_replace('.', ',', (string) $trail->getLengthKm()) . ' km';
$durationHours = $trail->getDurationHours();
$durationLabel = $durationHours === null
    ? '—'
    : str_replace('.', ',', (string) $durationHours) . ' h';
$description = $trail->getDescription() ?? 'Brak opisu szlaku.';
$region = $trail->getRegion() ?? 'Tatry';
?>
<main class="page">
        <section class="page-intro">
            <p class="breadcrumbs">
                <a href="/">Grań</a>
                <span>/</span>
                <a href="/trails">Szlaki</a>
                <span>/</span>
                <span><?= htmlspecialchars($trail->getName(), ENT_QUOTES, 'UTF-8') ?></span>
            </p>
            <p class="eyebrow"><?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?></p>
            <h1><?= htmlspecialchars($trail->getName(), ENT_QUOTES, 'UTF-8') ?></h1>
            <p>
                Opis trasy, parametry i miejsca wymagające uwagi przed wyjściem
                na grań.
            </p>
        </section>

        <?php
        $trailImagePath = $trail->getImagePath() ?? '';
        if ($trailImagePath !== ''):
            $trailImageAlt = $trail->getImageAlt() ?? $trail->getName();
        ?>
        <figure class="trail-hero">
            <img
                src="<?= htmlspecialchars($trailImagePath, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($trailImageAlt, ENT_QUOTES, 'UTF-8') ?>"
            >
        </figure>
        <?php endif; ?>

        <ul class="spec-strip">
            <li>
                <span>Ekspozycja</span>
                <strong><?= htmlspecialchars($trail->getExposureLabel(), ENT_QUOTES, 'UTF-8') ?></strong>
            </li>
            <li>
                <span>Trudność</span>
                <strong><?= (int) $trail->getTechnical() ?>/5</strong>
            </li>
            <li>
                <span>Kondycja</span>
                <strong><?= (int) $trail->getFitness() ?>/5</strong>
            </li>
            <li>
                <span>Długość</span>
                <strong><?= htmlspecialchars($lengthLabel, ENT_QUOTES, 'UTF-8') ?></strong>
            </li>
            <li>
                <span>Przewyższenie</span>
                <strong>+<?= (int) $trail->getElevationM() ?> m</strong>
            </li>
            <li>
                <span>Czas</span>
                <strong><?= htmlspecialchars($durationLabel, ENT_QUOTES, 'UTF-8') ?></strong>
            </li>
            <li>
                <span>Schronisko</span>
                <strong><?= $trail->hasHut() ? 'Tak' : 'Nie' ?></strong>
            </li>
        </ul>

        <section class="card">
            <h2>Charakterystyka szlaku</h2>
            <p><?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) ?></p>
        </section>

        <?php if (!empty($mapData) && is_array($mapData)): ?>
            <?php
            $mapJson = json_encode($mapData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS);
            ?>
            <section class="trail-map-layout" aria-labelledby="mapa-trasy">
                <article class="card">
                    <h2 id="mapa-trasy">Mapa satelitarna</h2>
                    <p class="meta">
                        Trasa z pliku GPX.
                        <?php if (!empty($mapData['isLoop'])): ?>
                            Pętla: start i meta są w tym samym miejscu.
                        <?php endif; ?>
                    </p>
                    <div
                        id="trail-map"
                        class="trail-map"
                        role="img"
                        aria-label="Mapa satelitarna trasy <?= htmlspecialchars($trail->getName(), ENT_QUOTES, 'UTF-8') ?>"
                    ></div>
                    <p class="meta map-attribution">
                        Podkład: Esri World Imagery. Trasa i profil wysokości pochodzą z pliku GPX.
                    </p>
                </article>
                <article class="card">
                    <h2>Profil wysokości</h2>
                    <div id="trail-elevation" class="trail-elevation"></div>
                    <h3>Ważniejsze punkty</h3>
                    <ol class="waypoint-list">
                        <?php foreach ($mapData['waypoints'] as $waypoint): ?>
                            <li>
                                <span class="waypoint-index"><?= (int) $waypoint['sort_order'] ?></span>
                                <span>
                                    <?= htmlspecialchars((string) $waypoint['name'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php if ($waypoint['elevation_m'] !== null): ?>
                                        <span class="meta"><?= (int) $waypoint['elevation_m'] ?> m n.p.m.</span>
                                    <?php endif; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </article>
            </section>
            <script type="application/json" id="trail-map-data"><?= $mapJson !== false ? $mapJson : '{}' ?></script>
        <?php else: ?>
            <section class="card media-placeholder">
                <h2>Mapa trasy</h2>
                <p>Dla tego szlaku nie ma jeszcze pliku GPX. Administrator może wgrać trasę z mapa-turystyczna.pl.</p>
            </section>
        <?php endif; ?>

        <section>
            <div class="section-heading">
                <h2>Kluczowe trudności</h2>
                <?php if (!empty($isAdmin)): ?>
                    <a class="button" href="/trails/<?= (int) $trail->getId() ?>/cruxes/new">Dodaj crux</a>
                <?php endif; ?>
            </div>
            <?php if ($cruxes === []): ?>
                <p class="meta">Brak cruxów dla tego szlaku.</p>
            <?php else: ?>
                <ol class="crux-list">
                    <?php foreach ($cruxes as $cruxItem): ?>
                        <?php
                        $cruxImage = $cruxItem->getImagePath() ?? '';
                        $cruxDescription = $cruxItem->getDescription() ?? 'Brak opisu cruxu.';
                        ?>
                        <li class="card">
                            <?php if ($cruxImage !== ''): ?>
                                <div class="trail-card-media">
                                    <img
                                        src="<?= htmlspecialchars($cruxImage, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($cruxItem->getName(), ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                </div>
                            <?php endif; ?>
                            <div class="crux-card-body">
                                <p class="meta">Crux <?= (int) $cruxItem->getSortOrder() ?></p>
                                <h3><?= htmlspecialchars($cruxItem->getName(), ENT_QUOTES, 'UTF-8') ?></h3>
                                <p><?= htmlspecialchars($cruxDescription, ENT_QUOTES, 'UTF-8') ?></p>
                                <a class="button" href="/trails/<?= (int) $trail->getId() ?>/cruxes/<?= (int) $cruxItem->getId() ?>">Zobacz szczegóły cruxu</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>

        <section class="card">
            <h2>Zanim wejdziesz na szlak</h2>
            <p class="warning-box">
                Sprawdź pogodę, komunikat TOPR i własne siły. Jeśli na cruxie
                robi się tłoczno albo warunki się pogarszają, zawrócenie jest
                właściwą decyzją.
            </p>
        </section>

        <?php if (!empty($isAdmin)): ?>
            <section class="card">
                <h2>Administracja</h2>
                <p>Możesz poprawić dane szlaku albo usunąć go razem z cruxami oraz wgranymi zdjęciami i filmami.</p>
                <p class="form-actions">
                    <a class="button" href="/trails/<?= (int) $trail->getId() ?>/edit">Edytuj szlak</a>
                </p>
                <form method="post" action="/trails/<?= (int) $trail->getId() ?>/delete">
                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <p class="form-actions">
                        <button type="submit">Usuń szlak</button>
                    </p>
                </form>
            </section>
        <?php endif; ?>
    </main>
