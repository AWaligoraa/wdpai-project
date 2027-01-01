<?php
require __DIR__ . '/i18n.html.php';
$trailCount = count($trails);
$resultLabel = $translator->plural('trails.count', $trailCount);
?>
<main class="page">
        <section class="page-intro">
            <p class="breadcrumbs">
                <a href="/"><?= $e('app.name') ?></a>
                <span>/</span>
                <span><?= $e('nav.trails') ?></span>
            </p>
            <p class="eyebrow"><?= $e('trails.eyebrow') ?></p>
            <h1><?= $e('trails.title') ?></h1>
            <p><?= $e('trails.lead') ?></p>
        </section>

        <div class="trails-layout">
            <aside class="card filters-sidebar" aria-labelledby="filters-title">
                <h2 id="filters-title"><?= $e('trails.filters') ?></h2>
                <form
                    class="filter-form"
                    method="get"
                    action="/trails"
                    data-validate="filters"
                    data-filter-api="1"
                    novalidate
                >
                    <fieldset class="filter-group">
                        <legend><?= $e('trails.exposure') ?></legend>
                        <p class="field">
                            <label for="exposure"><?= $e('trails.level') ?></label>
                            <select id="exposure" name="exposure">
                                <option value=""><?= $e('trails.exposure_any') ?></option>
                                <?php foreach (['niska', 'srednia', 'wysoka', 'skrajna'] as $value): ?>
                                    <option
                                        value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= ($filters['exposure'] ?? null) === $value ? 'selected' : '' ?>
                                    >
                                        <?= $e('exposure.option.' . $value) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </p>
                    </fieldset>

                    <fieldset class="filter-group">
                        <legend><?= $e('trails.technical') ?></legend>
                        <div class="range-row">
                            <p class="field">
                                <label for="technical-min"><?= $e('trails.from') ?></label>
                                <input
                                    id="technical-min"
                                    name="technical_min"
                                    type="number"
                                    min="1"
                                    max="5"
                                    placeholder="1"
                                    value="<?= $filters['technical_min'] !== null ? (int) $filters['technical_min'] : '' ?>"
                                >
                            </p>
                            <p class="field">
                                <label for="technical-max"><?= $e('trails.to') ?></label>
                                <input
                                    id="technical-max"
                                    name="technical_max"
                                    type="number"
                                    min="1"
                                    max="5"
                                    placeholder="5"
                                    value="<?= $filters['technical_max'] !== null ? (int) $filters['technical_max'] : '' ?>"
                                >
                            </p>
                        </div>
                    </fieldset>

                    <fieldset class="filter-group">
                        <legend><?= $e('trails.fitness') ?></legend>
                        <div class="range-row">
                            <p class="field">
                                <label for="fitness-min"><?= $e('trails.from') ?></label>
                                <input
                                    id="fitness-min"
                                    name="fitness_min"
                                    type="number"
                                    min="1"
                                    max="5"
                                    placeholder="1"
                                    value="<?= $filters['fitness_min'] !== null ? (int) $filters['fitness_min'] : '' ?>"
                                >
                            </p>
                            <p class="field">
                                <label for="fitness-max"><?= $e('trails.to') ?></label>
                                <input
                                    id="fitness-max"
                                    name="fitness_max"
                                    type="number"
                                    min="1"
                                    max="5"
                                    placeholder="5"
                                    value="<?= $filters['fitness_max'] !== null ? (int) $filters['fitness_max'] : '' ?>"
                                >
                            </p>
                        </div>
                    </fieldset>

                    <fieldset class="filter-group">
                        <legend><?= $e('trails.length') ?></legend>
                        <div class="range-row">
                            <p class="field">
                                <label for="km-min"><?= $e('trails.from') ?></label>
                                <input
                                    id="km-min"
                                    name="km_min"
                                    type="number"
                                    min="0"
                                    step="0.1"
                                    placeholder="0"
                                    value="<?= $filters['km_min'] !== null ? htmlspecialchars((string) $filters['km_min'], ENT_QUOTES, 'UTF-8') : '' ?>"
                                >
                            </p>
                            <p class="field">
                                <label for="km-max"><?= $e('trails.to') ?></label>
                                <input
                                    id="km-max"
                                    name="km_max"
                                    type="number"
                                    min="0"
                                    step="0.1"
                                    placeholder="30"
                                    value="<?= $filters['km_max'] !== null ? htmlspecialchars((string) $filters['km_max'], ENT_QUOTES, 'UTF-8') : '' ?>"
                                >
                            </p>
                        </div>
                    </fieldset>

                    <fieldset class="filter-group">
                        <legend><?= $e('trails.elevation') ?></legend>
                        <div class="range-row">
                            <p class="field">
                                <label for="elevation-min"><?= $e('trails.from') ?></label>
                                <input
                                    id="elevation-min"
                                    name="elevation_min"
                                    type="number"
                                    min="0"
                                    placeholder="0"
                                    value="<?= $filters['elevation_min'] !== null ? (int) $filters['elevation_min'] : '' ?>"
                                >
                            </p>
                            <p class="field">
                                <label for="elevation-max"><?= $e('trails.to') ?></label>
                                <input
                                    id="elevation-max"
                                    name="elevation_max"
                                    type="number"
                                    min="0"
                                    placeholder="2000"
                                    value="<?= $filters['elevation_max'] !== null ? (int) $filters['elevation_max'] : '' ?>"
                                >
                            </p>
                        </div>
                    </fieldset>

                    <p class="field field-checkbox">
                        <label for="huts">
                            <input
                                id="huts"
                                name="huts"
                                type="checkbox"
                                value="1"
                                <?= !empty($filters['huts']) ? 'checked' : '' ?>
                            >
                            <?= $e('trails.huts') ?>
                        </label>
                    </p>

                    <p class="form-actions">
                        <button type="submit"><?= $e('trails.apply') ?></button>
                        <a href="/trails" data-filter-clear><?= $e('trails.clear') ?></a>
                    </p>
                </form>
            </aside>

            <section class="trails-results" aria-labelledby="results-title" aria-live="polite">
                <div class="section-heading">
                    <h2 id="results-title"><?= $e('trails.results') ?></h2>
                    <p class="meta" data-results-count><?= htmlspecialchars($resultLabel, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <p class="filter-status" data-filter-status hidden></p>

                <?php if ($trailCount === 0): ?>
                    <p class="meta" data-results-empty><?= $e('trails.empty') ?></p>
                    <ul class="trail-results-list" data-results-list hidden></ul>
                <?php else: ?>
                    <p class="meta" data-results-empty hidden><?= $e('trails.empty') ?></p>
                    <ul class="trail-results-list" data-results-list>
                        <?php foreach ($trails as $trail): ?>
                            <?php
                            $lengthLabel = $translator->formatNumber($trail->getLengthKm());
                            $durationHours = $trail->getDurationHours();
                            $durationLabel = $durationHours === null
                                ? '-'
                                : $translator->formatNumber($durationHours);
                            $imagePath = $trail->getImagePath() ?? '';
                            $imageAlt = $trail->getImageAlt() ?? $trail->getName();
                            $shortDescription = $trail->getShortDescription(120, $locale);
                            if ($shortDescription === '') {
                                $shortDescription = $translator->get('trails.no_description');
                            }
                            ?>
                            <li class="card trail-result-card">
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
                                <div class="trail-result-body">
                                    <h3>
                                        <a href="/trails/<?= (int) $trail->getId() ?>">
                                            <?= htmlspecialchars($trail->getName(), ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </h3>
                                    <p class="param-row">
                                        <span><strong><?= htmlspecialchars($lengthLabel, ENT_QUOTES, 'UTF-8') ?> km</strong></span>
                                        <span>+<?= (int) $trail->getElevationM() ?> m</span>
                                        <span><?= $e('trails.duration_short', ['value' => $durationLabel]) ?></span>
                                        <span><?= $e('trails.technical_short', ['value' => (int) $trail->getTechnical()]) ?></span>
                                        <span><?= htmlspecialchars($translator->plural('trails.crux_count', $trail->getCruxCount()), ENT_QUOTES, 'UTF-8') ?></span>
                                    </p>
                                    <p>
                                        <?= htmlspecialchars($shortDescription, ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <a class="button" href="/trails/<?= (int) $trail->getId() ?>"><?= $e('trails.details') ?></a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </main>
