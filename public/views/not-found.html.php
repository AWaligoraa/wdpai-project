<main class="page page-empty">
        <section class="card empty-card">
            <p class="eyebrow"><?= htmlspecialchars((string) ($eyebrow ?? 'Błąd'), ENT_QUOTES, 'UTF-8') ?></p>
            <h1><?= htmlspecialchars((string) ($heading ?? '404'), ENT_QUOTES, 'UTF-8') ?></h1>
            <p><?= htmlspecialchars((string) ($message ?? 'Taka strona nie istnieje.'), ENT_QUOTES, 'UTF-8') ?></p>
            <p>
                <a class="button" href="<?= htmlspecialchars((string) ($actionHref ?? '/'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars((string) ($actionLabel ?? 'Wróć na stronę główną'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </p>
        </section>
    </main>
