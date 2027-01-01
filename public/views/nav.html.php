<?php require __DIR__ . '/i18n.html.php'; ?>
<header class="site-header">
    <p class="logo"><a href="/"><?= $e('app.name') ?></a></p>
    <nav>
        <ul class="nav-list">
            <li><a href="/"><?= $e('nav.home') ?></a></li>
            <li><a href="/trails"><?= $e('nav.trails') ?></a></li>
            <li><a href="/#o-aplikacji"><?= $e('nav.about') ?></a></li>
            <?php if (!empty($isAdmin)): ?>
                <li><a href="/trails/new"><?= $e('nav.add_trail') ?></a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="header-actions">
        <div class="lang-switch" role="group" aria-label="<?= $e('nav.language') ?>">
            <a
                href="/lang/pl"
                hreflang="pl"
                <?= $locale === 'pl' ? 'aria-current="true"' : '' ?>
            ><?= $e('nav.lang_pl') ?></a>
            <a
                href="/lang/en"
                hreflang="en"
                <?= $locale === 'en' ? 'aria-current="true"' : '' ?>
            ><?= $e('nav.lang_en') ?></a>
        </div>
        <button
            class="theme-toggle"
            type="button"
            aria-label="<?= $e('js.theme_dark') ?>"
            aria-pressed="false"
            title="<?= $e('nav.theme') ?>"
        >
            <svg class="theme-icon theme-icon-moon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 14.5A8.5 8.5 0 1 1 9.5 3 7 7 0 0 0 21 14.5z"></path>
            </svg>
            <svg class="theme-icon theme-icon-sun" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <circle cx="12" cy="12" r="4"></circle>
                <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"></path>
            </svg>
        </button>
        <?php if (!empty($currentUserId)): ?>
            <span class="meta auth-user">
                <?= htmlspecialchars((string) ($currentUserName ?? ''), ENT_QUOTES, 'UTF-8') ?>
                (<?= htmlspecialchars((string) ($currentUserRole ?? 'USER'), ENT_QUOTES, 'UTF-8') ?>)
            </span>
            <form class="logout-form" method="post" action="/logout">
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >
                <button type="submit"><?= $e('nav.logout') ?></button>
            </form>
        <?php else: ?>
            <a class="button" href="/login"><?= $e('nav.login') ?></a>
            <a class="user-icon" href="/register" aria-label="<?= $e('nav.register') ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="12" cy="8" r="3.5"></circle>
                    <path d="M5 20a7 7 0 0 1 14 0"></path>
                </svg>
            </a>
        <?php endif; ?>
    </div>
</header>
