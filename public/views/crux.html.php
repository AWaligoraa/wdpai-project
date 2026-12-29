<main class="page">
        <section class="page-intro">
            <p class="eyebrow">
                Szlak <?= (int) $trailId ?> · crux <?= (int) $crux->getId() ?>
            </p>
            <h1><?= htmlspecialchars($crux->getName(), ENT_QUOTES, 'UTF-8') ?></h1>
            <p>
                Najtrudniejsze miejsce na trasie: opis, zdjęcie i film przejścia.
            </p>
        </section>

        <section class="card">
            <h2>Opis</h2>
            <p>
                <?= htmlspecialchars(
                    $crux->getDescription() ?? 'Brak opisu cruxu.',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>
            <p class="form-actions">
                <a class="button" href="/trails/<?= (int) $trailId ?>">Wróć do szlaku</a>
                <?php if (!empty($isAdmin)): ?>
                    <a href="/trails/<?= (int) $trailId ?>/cruxes/<?= (int) $crux->getId() ?>/edit">Edytuj crux</a>
                <?php endif; ?>
            </p>
            <?php if (!empty($isAdmin)): ?>
                <form method="post" action="/trails/<?= (int) $trailId ?>/cruxes/<?= (int) $crux->getId() ?>/delete">
                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <button type="submit">Usuń crux</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="detail-grid">
            <article class="card">
                <h2>Zdjęcie główne</h2>
                <?php if ($mainImage !== null): ?>
                    <img
                        class="media-image"
                        src="<?= htmlspecialchars($mainImage->getPath(), ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars((string) ($mainImage->getAlt() ?? $crux->getName()), ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <?php if (!empty($mainImage->getAlt())): ?>
                        <p class="meta"><?= htmlspecialchars((string) $mainImage->getAlt(), ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                <?php elseif ($crux->getImagePath()): ?>
                    <img
                        class="media-image"
                        src="<?= htmlspecialchars((string) $crux->getImagePath(), ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($crux->getName(), ENT_QUOTES, 'UTF-8') ?>"
                    >
                <?php else: ?>
                    <p class="meta">Brak zdjęcia głównego.</p>
                <?php endif; ?>
            </article>
            <article class="card">
                <h2>Filmy</h2>
                <?php if (($videos ?? []) !== []): ?>
                    <?php foreach ($videos as $video): ?>
                        <video class="media-video" controls src="<?= htmlspecialchars($video->getPath(), ENT_QUOTES, 'UTF-8') ?>"></video>
                    <?php endforeach; ?>
                <?php elseif ($crux->getVideoPath()): ?>
                    <video class="media-video" controls src="<?= htmlspecialchars((string) $crux->getVideoPath(), ENT_QUOTES, 'UTF-8') ?>"></video>
                <?php else: ?>
                    <p class="meta">Brak filmów z przejścia.</p>
                <?php endif; ?>
            </article>
        </section>

        <section>
            <h2>Zdjęcia z przejścia</h2>
            <?php if (($gallery ?? []) === []): ?>
                <p class="meta">Brak dodatkowych zdjęć z przejścia.</p>
            <?php else: ?>
                <div class="media-grid">
                    <?php foreach ($gallery as $item): ?>
                        <figure class="media-preview">
                            <img
                                class="media-image"
                                src="<?= htmlspecialchars($item->getPath(), ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars((string) ($item->getAlt() ?? $crux->getName()), ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <?php if (!empty($item->getAlt())): ?>
                                <figcaption class="meta"><?= htmlspecialchars((string) $item->getAlt(), ENT_QUOTES, 'UTF-8') ?></figcaption>
                            <?php endif; ?>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
