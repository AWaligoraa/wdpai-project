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

        <section class="detail-grid">
            <article class="card">
                <h2>Charakterystyka szlaku</h2>
                <p><?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) ?></p>
            </article>
            <article class="card media-placeholder">
                <h2>Mapa odcinka</h2>
                <p>Tu będzie mapa z zaznaczonymi cruxami na trasie.</p>
            </article>
        </section>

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
