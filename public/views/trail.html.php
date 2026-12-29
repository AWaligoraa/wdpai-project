<?php
$lengthLabel = str_replace('.', ',', (string) $trail->getLengthKm()) . ' km';
$difficultyLabel = $trail->getTechnical() . '/5';
$description = $trail->getDescription() ?? 'Brak opisu szlaku.';
?>
<main class="page">
        <section class="page-intro">
            <p class="eyebrow">Szlak <?= (int) $trail->getId() ?></p>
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
        <figure class="card">
            <img
                class="media-image"
                src="<?= htmlspecialchars($trailImagePath, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($trailImageAlt, ENT_QUOTES, 'UTF-8') ?>"
            >
        </figure>
        <?php endif; ?>

        <section class="detail-grid">
            <article class="card">
                <h2>Parametry</h2>
                <dl class="spec-list">
                    <div>
                        <dt>Długość</dt>
                        <dd><?= htmlspecialchars($lengthLabel, ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div>
                        <dt>Trudność</dt>
                        <dd><?= htmlspecialchars($difficultyLabel, ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div>
                        <dt>Ekspozycja</dt>
                        <dd><?= htmlspecialchars($trail->getExposureLabel(), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div>
                        <dt>Przewyższenie</dt>
                        <dd><?= (int) $trail->getElevationM() ?> m</dd>
                    </div>
                </dl>
            </article>

            <article class="card">
                <h2>Opis</h2>
                <p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>
            </article>
        </section>

        <section>
            <h2>Cruxy</h2>
            <?php if (!empty($isAdmin)): ?>
                <p class="form-actions">
                    <a class="button" href="/trails/<?= (int) $trail->getId() ?>/cruxes/new">Dodaj crux</a>
                </p>
            <?php endif; ?>
            <?php if ($cruxes === []): ?>
                <p class="meta">Brak cruxów dla tego szlaku.</p>
            <?php else: ?>
                <ol class="card-grid crux-list">
                    <?php foreach ($cruxes as $cruxItem): ?>
                        <li class="card">
                            <h3><?= htmlspecialchars($cruxItem->getName(), ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="meta">Crux <?= (int) $cruxItem->getSortOrder() ?></p>
                            <a class="button" href="/trails/<?= (int) $trail->getId() ?>/cruxes/<?= (int) $cruxItem->getId() ?>">Zobacz crux</a>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>

        <section class="card media-placeholder">
            <h2>Mapa</h2>
            <p>Tu będzie mapa z zaznaczonymi cruxami.</p>
        </section>

        <?php if (!empty($isAdmin)): ?>
            <section class="card">
                <h2>Administracja</h2>
                <p>Usunięcie szlaku kasuje też jego cruxy oraz wgrane zdjęcia i filmy.</p>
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
