<?php
require __DIR__ . '/i18n.html.php';
$lengthLabel = $translator->formatNumber($trail->getLengthKm()) . ' km';
$durationHours = $trail->getDurationHours();
$durationLabel = $durationHours === null
    ? '—'
    : $translator->formatNumber($durationHours) . ' h';
$description = $trail->descriptionForLocale($locale) ?? $translator->get('trail.no_description');
$region = $trail->getRegion() ?? $translator->get('trail.default_region');
?>
<main class="page">
        <section class="page-intro">
            <p class="breadcrumbs">
                <a href="/"><?= $e('app.name') ?></a>
                <span>/</span>
                <a href="/trails"><?= $e('nav.trails') ?></a>
                <span>/</span>
                <span><?= htmlspecialchars($trail->getName(), ENT_QUOTES, 'UTF-8') ?></span>
            </p>
            <p class="eyebrow"><?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?></p>
            <h1><?= htmlspecialchars($trail->getName(), ENT_QUOTES, 'UTF-8') ?></h1>
            <p><?= $e('trail.lead') ?></p>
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
                <span><?= $e('trail.exposure') ?></span>
                <strong><?= $e('exposure.' . $trail->getExposure()) ?></strong>
            </li>
            <li>
                <span><?= $e('trail.technical') ?></span>
                <strong><?= (int) $trail->getTechnical() ?>/5</strong>
            </li>
            <li>
                <span><?= $e('trail.fitness') ?></span>
                <strong><?= (int) $trail->getFitness() ?>/5</strong>
            </li>
            <li>
                <span><?= $e('trail.length') ?></span>
                <strong><?= htmlspecialchars($lengthLabel, ENT_QUOTES, 'UTF-8') ?></strong>
            </li>
            <li>
                <span><?= $e('trail.elevation') ?></span>
                <strong>+<?= (int) $trail->getElevationM() ?> m</strong>
            </li>
            <li>
                <span><?= $e('trail.duration') ?></span>
                <strong><?= htmlspecialchars($durationLabel, ENT_QUOTES, 'UTF-8') ?></strong>
            </li>
            <li>
                <span><?= $e('trail.hut') ?></span>
                <strong><?= $trail->hasHut() ? $e('trail.yes') : $e('trail.no') ?></strong>
            </li>
        </ul>

        <section class="card">
            <h2><?= $e('trail.about') ?></h2>
            <p><?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) ?></p>
        </section>

        <?php if (!empty($mapData) && is_array($mapData)): ?>
            <?php
            $mapJson = json_encode($mapData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS);
            ?>
            <section class="trail-map-layout" aria-labelledby="mapa-trasy">
                <article class="card">
                    <h2 id="mapa-trasy"><?= $e('trail.map_title') ?></h2>
                    <p class="meta">
                        <?= $e('trail.map_lead') ?>
                        <?php if (!empty($mapData['isLoop'])): ?>
                            <?= $e('trail.map_loop') ?>
                        <?php endif; ?>
                    </p>
                    <div
                        id="trail-map"
                        class="trail-map"
                        role="img"
                        aria-label="<?= $e('trail.map_aria', ['name' => $trail->getName()]) ?>"
                    ></div>
                    <p class="meta map-attribution"><?= $e('trail.map_attribution') ?></p>
                </article>
                <article class="card">
                    <h2><?= $e('trail.elevation_profile') ?></h2>
                    <div id="trail-elevation" class="trail-elevation"></div>
                    <h3><?= $e('trail.waypoints') ?></h3>
                    <ol class="waypoint-list">
                        <?php foreach ($mapData['waypoints'] as $waypoint): ?>
                            <li>
                                <span class="waypoint-index"><?= (int) $waypoint['sort_order'] ?></span>
                                <span>
                                    <?= htmlspecialchars((string) $waypoint['name'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php if ($waypoint['elevation_m'] !== null): ?>
                                        <span class="meta"><?= $e('trail.asl', ['value' => (int) $waypoint['elevation_m']]) ?></span>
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
                <h2><?= $e('trail.map_missing_title') ?></h2>
                <p><?= $e('trail.map_missing') ?></p>
            </section>
        <?php endif; ?>

        <section>
            <div class="section-heading">
                <h2><?= $e('trail.cruxes') ?></h2>
                <?php if (!empty($isAdmin)): ?>
                    <a class="button" href="/trails/<?= (int) $trail->getId() ?>/cruxes/new"><?= $e('trail.add_crux') ?></a>
                <?php endif; ?>
            </div>
            <?php if ($cruxes === []): ?>
                <p class="meta"><?= $e('trail.cruxes_empty') ?></p>
            <?php else: ?>
                <ol class="crux-list">
                    <?php foreach ($cruxes as $cruxItem): ?>
                        <?php
                        $cruxImage = $cruxItem->getImagePath() ?? '';
                        $cruxDescription = $cruxItem->descriptionForLocale($locale) ?? $translator->get('trail.crux_no_description');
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
                                <p class="meta"><?= $e('trail.crux_order', ['value' => (int) $cruxItem->getSortOrder()]) ?></p>
                                <h3><?= htmlspecialchars($cruxItem->getName(), ENT_QUOTES, 'UTF-8') ?></h3>
                                <p><?= htmlspecialchars($cruxDescription, ENT_QUOTES, 'UTF-8') ?></p>
                                <a class="button" href="/trails/<?= (int) $trail->getId() ?>/cruxes/<?= (int) $cruxItem->getId() ?>"><?= $e('trail.crux_details') ?></a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>

        <section class="card">
            <h2><?= $e('trail.before') ?></h2>
            <p class="warning-box"><?= $e('trail.warning') ?></p>
        </section>

        <?php if (!empty($isAdmin)): ?>
            <section class="card">
                <h2><?= $e('trail.admin') ?></h2>
                <p><?= $e('trail.admin_lead') ?></p>
                <p class="form-actions">
                    <a class="button" href="/trails/<?= (int) $trail->getId() ?>/edit"><?= $e('trail.edit') ?></a>
                </p>
                <form method="post" action="/trails/<?= (int) $trail->getId() ?>/delete">
                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <p class="form-actions">
                        <button type="submit"><?= $e('trail.delete') ?></button>
                    </p>
                </form>
            </section>
        <?php endif; ?>
    </main>
