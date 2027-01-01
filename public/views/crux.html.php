<?php
require __DIR__ . '/i18n.html.php';
$trailName = $trail->getName();
$description = $crux->descriptionForLocale($locale) ?? $translator->get('crux.no_description');
?>
<main class="page">
        <section class="page-intro">
            <p class="breadcrumbs">
                <a href="/"><?= $e('app.name') ?></a>
                <span>/</span>
                <a href="/trails"><?= $e('nav.trails') ?></a>
                <span>/</span>
                <a href="/trails/<?= (int) $trailId ?>"><?= htmlspecialchars($trailName, ENT_QUOTES, 'UTF-8') ?></a>
                <span>/</span>
                <span><?= htmlspecialchars($crux->getName(), ENT_QUOTES, 'UTF-8') ?></span>
            </p>
            <p class="eyebrow"><?= $e('crux.eyebrow', ['order' => (int) $crux->getSortOrder(), 'trail' => $trailName]) ?></p>
            <h1><?= htmlspecialchars($crux->getName(), ENT_QUOTES, 'UTF-8') ?></h1>
            <p><?= $e('crux.lead') ?></p>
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
                <h2><?= $e('crux.description') ?></h2>
                <p><?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) ?></p>
                <?php if ($mainImage !== null && !empty($mainImage->getAlt())): ?>
                    <p class="meta"><?= htmlspecialchars((string) $mainImage->getAlt(), ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <p class="form-actions">
                    <a class="button" href="/trails/<?= (int) $trailId ?>"><?= $e('crux.back') ?></a>
                    <?php if (!empty($isAdmin)): ?>
                        <a class="button" href="/trails/<?= (int) $trailId ?>/cruxes/<?= (int) $crux->getId() ?>/edit"><?= $e('crux.edit') ?></a>
                    <?php endif; ?>
                </p>
                <?php if (!empty($isAdmin)): ?>
                    <form method="post" action="/trails/<?= (int) $trailId ?>/cruxes/<?= (int) $crux->getId() ?>/delete">
                        <input
                            type="hidden"
                            name="csrfToken"
                            value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                        >
                        <button type="submit"><?= $e('crux.delete') ?></button>
                    </form>
                <?php endif; ?>
            </article>
            <article class="card">
                <h2><?= $e('crux.video') ?></h2>
                <?php if (is_array($video ?? null)): ?>
                    <iframe
                        class="media-video"
                        src="<?= htmlspecialchars((string) $video['embedUrl'], ENT_QUOTES, 'UTF-8') ?>"
                        title="<?= $e('crux.video_title', ['name' => $crux->getName()]) ?>"
                        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                    ></iframe>
                    <?php if ($video['startLabel'] !== '' || $video['endLabel'] !== ''): ?>
                        <p class="meta">
                            <?= $e('crux.video_fragment') ?>
                            <?php if ($video['startLabel'] !== ''): ?>
                                <?= $e('crux.video_from', ['value' => (string) $video['startLabel']]) ?>
                            <?php endif; ?>
                            <?php if ($video['endLabel'] !== ''): ?>
                                <?= $e('crux.video_to', ['value' => (string) $video['endLabel']]) ?>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                    <p class="meta">
                        <a href="<?= htmlspecialchars((string) $video['watchUrl'], ENT_QUOTES, 'UTF-8') ?>" rel="noopener noreferrer" target="_blank"><?= $e('crux.video_watch') ?></a>
                    </p>
                <?php else: ?>
                    <p class="meta"><?= $e('crux.video_missing') ?></p>
                <?php endif; ?>
                <p class="warning-box"><?= $e('crux.warning') ?></p>
            </article>
        </section>

        <section>
            <h2><?= $e('crux.gallery') ?></h2>
            <?php if (($gallery ?? []) === []): ?>
                <p class="meta"><?= $e('crux.gallery_empty') ?></p>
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
