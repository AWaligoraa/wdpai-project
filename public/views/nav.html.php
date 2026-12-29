<header class="site-header">
    <p class="logo"><a href="/">Grań</a></p>
    <nav>
        <ul class="nav-list">
            <li><a href="/">Strona główna</a></li>
            <li><a href="/trails">Szlaki</a></li>
            <li><a href="/#o-aplikacji">O aplikacji</a></li>
            <?php if (!empty($isAdmin)): ?>
                <li><a href="/trails/new">Dodaj szlak</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="header-actions">
        <button
            class="theme-toggle"
            type="button"
            aria-label="Włącz ciemny motyw"
            aria-pressed="false"
            title="Zmień motyw"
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
                <button type="submit">Wyloguj</button>
            </form>
        <?php else: ?>
            <a class="button" href="/login">Zaloguj</a>
            <a class="user-icon" href="/register" aria-label="Załóż konto">
                <svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="12" cy="8" r="3.5"></circle>
                    <path d="M5 20a7 7 0 0 1 14 0"></path>
                </svg>
            </a>
        <?php endif; ?>
    </div>
</header>
