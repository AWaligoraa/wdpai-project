<?php
$trailCount = count($trails);
$resultLabel = $trailCount === 1 ? '1 szlak' : $trailCount . ' szlaki';
if ($trailCount === 0 || $trailCount >= 5) {
    $resultLabel = $trailCount . ' szlaków';
}
?>
<main class="page">
        <section class="page-intro">
            <p class="breadcrumbs">
                <a href="/">Grań</a>
                <span>/</span>
                <span>Szlaki</span>
            </p>
            <p class="eyebrow">Odkrywaj Tatry</p>
            <h1>Szlaki w Tatrach</h1>
            <p>
                Ustaw filtry po lewej i porównaj ekspozycję, trudność,
                długość oraz schroniska, zanim wybierzesz trasę.
            </p>
        </section>

        <div class="trails-layout">
            <aside class="card filters-sidebar" aria-labelledby="filters-title">
                <h2 id="filters-title">Filtry</h2>
                <form class="filter-form" method="get" action="/trails" data-validate="filters" novalidate>
                    <fieldset class="filter-group">
                        <legend>Ekspozycja</legend>
                        <p class="field">
                            <label for="exposure">Poziom</label>
                            <select id="exposure" name="exposure">
                                <option value="">Dowolna</option>
                                <?php foreach (['niska' => 'Niska', 'srednia' => 'Średnia', 'wysoka' => 'Wysoka', 'skrajna' => 'Skrajna'] as $value => $label): ?>
                                    <option
                                        value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= ($filters['exposure'] ?? null) === $value ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </p>
                    </fieldset>

                    <fieldset class="filter-group">
                        <legend>Trudność techniczna</legend>
                        <div class="range-row">
                            <p class="field">
                                <label for="technical-min">Od</label>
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
                                <label for="technical-max">Do</label>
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
                        <legend>Wymagana kondycja</legend>
                        <div class="range-row">
                            <p class="field">
                                <label for="fitness-min">Od</label>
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
                                <label for="fitness-max">Do</label>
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
                        <legend>Długość (km)</legend>
                        <div class="range-row">
                            <p class="field">
                                <label for="km-min">Od</label>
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
                                <label for="km-max">Do</label>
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
                        <legend>Przewyższenie (m)</legend>
                        <div class="range-row">
                            <p class="field">
                                <label for="elevation-min">Od</label>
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
                                <label for="elevation-max">Do</label>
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
                            Tylko ze schroniskiem
                        </label>
                    </p>

                    <p class="form-actions">
                        <button type="submit">Pokaż szlaki</button>
                        <a href="/trails">Wyczyść</a>
                    </p>
                </form>
            </aside>

            <section class="trails-results" aria-labelledby="results-title">
                <div class="section-heading">
                    <h2 id="results-title">Wyniki</h2>
                    <p class="meta"><?= htmlspecialchars($resultLabel, ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <?php if ($trailCount === 0): ?>
                    <p class="meta">Brak szlaków dla wybranych filtrów.</p>
                <?php else: ?>
                    <ul class="trail-results-list">
                        <?php foreach ($trails as $trail): ?>
                            <?php
                            $lengthLabel = str_replace('.', ',', (string) $trail->getLengthKm());
                            $durationHours = $trail->getDurationHours();
                            $durationLabel = $durationHours === null
                                ? '-'
                                : str_replace('.', ',', (string) $durationHours);
                            $imagePath = $trail->getImagePath() ?? '';
                            $imageAlt = $trail->getImageAlt() ?? $trail->getName();
                            $cruxCount = $trail->getCruxCount();
                            $cruxLabel = $cruxCount === 1 ? '1 crux' : $cruxCount . ' cruxy';
                            if ($cruxCount === 0 || $cruxCount >= 5) {
                                $cruxLabel = $cruxCount . ' cruxów';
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
                                        <span class="badge">Ekspozycja <?= htmlspecialchars($trail->getExposureLabel(), ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php if ($trail->hasHut()): ?>
                                            <span class="badge badge-accent">Schronisko</span>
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
                                        <span>ok. <?= htmlspecialchars($durationLabel, ENT_QUOTES, 'UTF-8') ?> h</span>
                                        <span>trudność <?= (int) $trail->getTechnical() ?>/5</span>
                                        <span><?= htmlspecialchars($cruxLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                    </p>
                                    <p>
                                        <?= htmlspecialchars($trail->getShortDescription(120), ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <a class="button" href="/trails/<?= (int) $trail->getId() ?>">Pokaż szczegóły</a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </main>
