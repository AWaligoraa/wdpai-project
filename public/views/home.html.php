<?php require __DIR__ . '/i18n.html.php'; ?>
<main>
        <section class="hero">
            <div class="hero-copy">
                <p class="hero-badge"><?= $e('home.badge') ?></p>
                <h1><?= $e('home.title') ?></h1>
                <p><?= $e('home.lead') ?></p>
                <p class="hero-actions">
                    <a class="button button-accent" href="/trails"><?= $e('home.cta') ?></a>
                    <a class="button button-ghost" href="/trails"><?= $e('home.cta_secondary') ?></a>
                </p>
                <ul class="stats">
                    <li>
                        <strong><?= (int) ($trailCount ?? 0) ?></strong>
                        <span><?= $e('home.stat_trails') ?></span>
                    </li>
                    <li>
                        <strong><?= (int) ($cruxCount ?? 0) ?></strong>
                        <span><?= $e('home.stat_cruxes') ?></span>
                    </li>
                    <li>
                        <strong><?= (int) ($hutCount ?? 0) ?></strong>
                        <span><?= $e('home.stat_huts') ?></span>
                    </li>
                </ul>
            </div>
            <figure class="hero-media">
                <img
                    src="/images/hero-gran.jpg"
                    alt="<?= $e('home.hero_alt') ?>"
                    width="1600"
                    height="1067"
                >
                <div class="hero-media-tag">
                    <span class="hero-media-tag-label"><?= $e('home.region_label') ?></span>
                    <strong><?= $e('home.region') ?></strong>
                </div>
                <figcaption class="hero-media-bar">
                    <div>
                        <span class="hero-media-bar-label"><?= $e('home.point_label') ?></span>
                        <strong><?= $e('home.point') ?></strong>
                    </div>
                    <span class="hero-warning"><?= $e('home.warning') ?></span>
                </figcaption>
            </figure>
        </section>

        <section id="o-aplikacji">
            <div class="section-heading">
                <h2><?= $e('home.layers') ?></h2>
            </div>
            <ul class="card-grid">
                <li class="card feature-card">
                    <h3><?= $e('home.feature1_title') ?></h3>
                    <p><?= $e('home.feature1') ?></p>
                </li>
                <li class="card feature-card">
                    <h3><?= $e('home.feature2_title') ?></h3>
                    <p><?= $e('home.feature2') ?></p>
                </li>
                <li class="card feature-card">
                    <h3><?= $e('home.feature3_title') ?></h3>
                    <p><?= $e('home.feature3') ?></p>
                </li>
            </ul>
        </section>

        <section>
            <div class="section-heading">
                <h2><?= $e('home.popular') ?></h2>
                <a href="/trails"><?= $e('home.see_all') ?></a>
            </div>
            <p class="chip-row">
                <a class="chip" href="/trails?exposure=wysoka"><?= $e('home.chip_exposure') ?></a>
                <a class="chip" href="/trails?huts=1"><?= $e('home.chip_hut') ?></a>
                <a class="chip" href="/trails?technical_max=3"><?= $e('home.chip_easy') ?></a>
            </p>
            <?php if (($featuredTrails ?? []) === []): ?>
                <p class="meta"><?= $e('home.empty') ?></p>
            <?php else: ?>
                <ul class="card-grid">
                    <?php foreach ($featuredTrails as $trail): ?>
                        <?php
                        $lengthLabel = $translator->formatNumber($trail->getLengthKm());
                        $durationHours = $trail->getDurationHours();
                        $durationLabel = $durationHours === null
                            ? '-'
                            : $translator->formatNumber($durationHours);
                        $imagePath = $trail->getImagePath() ?? '';
                        $imageAlt = $trail->getImageAlt() ?? $trail->getName();
                        $shortDescription = $trail->getShortDescription(110, $locale);
                        if ($shortDescription === '') {
                            $shortDescription = $translator->get('trails.no_description');
                        }
                        ?>
                        <li class="card trail-card">
                            <div class="trail-card-media">
                                <?php if ($imagePath !== ''): ?>
                                    <img
                                        src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8') ?>"
                                        width="800"
                                        height="520"
                                    >
                                <?php endif; ?>
                                <div class="badge-row">
                                    <span class="badge"><?= $e('trails.exposure_badge', ['value' => $translator->get('exposure.' . $trail->getExposure())]) ?></span>
                                    <?php if ($trail->hasHut()): ?>
                                        <span class="badge badge-accent"><?= $e('trails.hut_badge') ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="trail-card-body">
                                <h3><a href="/trails/<?= (int) $trail->getId() ?>"><?= htmlspecialchars($trail->getName(), ENT_QUOTES, 'UTF-8') ?></a></h3>
                                <p class="param-row">
                                    <span><strong><?= htmlspecialchars($lengthLabel, ENT_QUOTES, 'UTF-8') ?> km</strong></span>
                                    <span>+<?= (int) $trail->getElevationM() ?> m</span>
                                    <span><?= $e('trails.duration_short', ['value' => $durationLabel]) ?></span>
                                </p>
                                <p><?= htmlspecialchars($shortDescription, ENT_QUOTES, 'UTF-8') ?></p>
                                <a class="button" href="/trails/<?= (int) $trail->getId() ?>"><?= $e('home.details') ?></a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="card elevation-card">
            <h2><?= $e('home.elevation_title') ?></h2>
            <p><?= $e('home.elevation_lead') ?></p>
            <svg class="ridge-line" viewBox="0 0 640 120" role="img" aria-label="<?= $e('home.elevation_alt') ?>">
                <path d="M0 90 L80 78 L140 95 L220 40 L300 55 L360 18 L440 48 L520 30 L640 70" fill="none" stroke="currentColor" stroke-width="3"></path>
                <circle cx="220" cy="40" r="4"></circle>
                <circle cx="360" cy="18" r="4"></circle>
                <circle cx="520" cy="30" r="4"></circle>
            </svg>
        </section>

        <section class="banner">
            <div>
                <h2><?= $e('home.banner_title') ?></h2>
                <p><?= $e('home.banner_lead') ?></p>
            </div>
            <a class="button button-accent" href="/trails"><?= $e('home.cta') ?></a>
        </section>
    </main>
