<?php
$trailName = $trail->getName();
$description = $crux->getDescription() ?? 'Brak opisu cruxu.';
?>
<main class="page">
        <section class="page-intro">
            <p class="breadcrumbs">
                <a href="/">Grań</a>
                <span>/</span>
                <a href="/trails">Szlaki</a>
                <span>/</span>
                <a href="/trails/<?= (int) $trailId ?>"><?= htmlspecialchars($trailName, ENT_QUOTES, 'UTF-8') ?></a>
                <span>/</span>
                <span><?= htmlspecialchars($crux->getName(), ENT_QUOTES, 'UTF-8') ?></span>
            </p>
            <p class="eyebrow">Crux <?= (int) $crux->getSortOrder() ?> · <?= htmlspecialchars($trailName, ENT_QUOTES, 'UTF-8') ?></p>
            <h1><?= htmlspecialchars($crux->getName(), ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Najtrudniejsze miejsce na trasie: opis, zdjęcia i film przejścia.</p>
        </section>

        <?php if ($mainImage !== null): ?>
            <figure class="crux-hero">
                <img
                    src="<?= htmlspecialchars($mainImage->getPath(), ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars((string) ($mainImage->getAlt() ?? $crux->getName()), ENT_QUOTES, 'UTF-8') ?>"
                >
            </figure>
        <?php elseif ($crux->getImagePath()): ?>
            <figure class="crux-hero">
                <img
                    src="<?= htmlspecialchars((string) $crux->getImagePath(), ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($crux->getName(), ENT_QUOTES, 'UTF-8') ?>"
                >
            </figure>
        <?php endif; ?>

        <section class="detail-grid">
            <article class="card">
                <h2>Opis przejścia</h2>
                <p><?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) ?></p>
                <?php if ($mainImage !== null && !empty($mainImage->getAlt())): ?>
                    <p class="meta"><?= htmlspecialchars((string) $mainImage->getAlt(), ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <p class="form-actions">
                    <a class="button" href="/trails/<?= (int) $trailId ?>">Wróć do szlaku</a>
                    <?php if (!empty($isAdmin)): ?>
                        <a class="button" href="/trails/<?= (int) $trailId ?>/cruxes/<?= (int) $crux->getId() ?>/edit">Edytuj crux</a>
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
            </article>
            <article class="card">
                <h2>Film z przejścia</h2>
                <?php if (is_array($video ?? null)): ?>
                    <iframe
                        class="media-video"
                        src="<?= htmlspecialchars((string) $video['embedUrl'], ENT_QUOTES, 'UTF-8') ?>"
                        title="Film z przejścia: <?= htmlspecialchars($crux->getName(), ENT_QUOTES, 'UTF-8') ?>"
                        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                    ></iframe>
                    <?php if ($video['startLabel'] !== '' || $video['endLabel'] !== ''): ?>
                        <p class="meta">
                            Fragment
                            <?php if ($video['startLabel'] !== ''): ?>
                                od <?= htmlspecialchars((string) $video['startLabel'], ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                            <?php if ($video['endLabel'] !== ''): ?>
                                do <?= htmlspecialchars((string) $video['endLabel'], ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                    <p class="meta">
                        <a href="<?= htmlspecialchars((string) $video['watchUrl'], ENT_QUOTES, 'UTF-8') ?>" rel="noopener noreferrer" target="_blank">Otwórz film na YouTube</a>
                    </p>
                <?php else: ?>
                    <p class="meta">Brak filmu z przejścia.</p>
                <?php endif; ?>
                <p class="warning-box">
                    Na tym odcinku trzymaj się ubezpieczeń i nie wyprzedzaj
                    na ślepo. Przy oblodzeniu albo burzy zejdź z grani.
                </p>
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
