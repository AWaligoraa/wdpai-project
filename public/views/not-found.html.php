<?php require __DIR__ . '/i18n.html.php'; ?>
<main class="page page-empty">
        <section class="card empty-card">
            <p class="eyebrow"><?= htmlspecialchars((string) ($eyebrow ?? $translator->get('not_found.eyebrow')), ENT_QUOTES, 'UTF-8') ?></p>
            <h1><?= htmlspecialchars((string) ($heading ?? '404'), ENT_QUOTES, 'UTF-8') ?></h1>
            <p><?= htmlspecialchars((string) ($message ?? $translator->get('not_found.message')), ENT_QUOTES, 'UTF-8') ?></p>
            <p>
                <a class="button" href="<?= htmlspecialchars((string) ($actionHref ?? '/'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars((string) ($actionLabel ?? $translator->get('not_found.home')), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </p>
        </section>
    </main>
