<?php require __DIR__ . '/i18n.html.php'; ?>
<!doctype html>
<html lang="<?= htmlspecialchars((string) $locale, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars((string) $pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <script>
        (function () {
            const storageKey = 'theme';
            let savedTheme = null;

            try {
                savedTheme = localStorage.getItem(storageKey);
            } catch (error) {
                savedTheme = null;
            }

            const hasSavedTheme = savedTheme === 'light' || savedTheme === 'dark';
            const systemPrefersDark = window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).matches;

            document.documentElement.dataset.theme = hasSavedTheme
                ? savedTheme
                : (systemPrefersDark ? 'dark' : 'light');
        })();
    </script>
    <?php
    $stylePath = dirname(__DIR__) . '/css/style.css';
    $styleVersion = is_file($stylePath) ? (string) filemtime($stylePath) : '1';
    $jsMessagesJson = json_encode($jsMessages, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS);
    ?>
    <link rel="stylesheet" href="/css/style.css?v=<?= htmlspecialchars($styleVersion, ENT_QUOTES, 'UTF-8') ?>">
    <?php if (!empty($includeMap)): ?>
        <link rel="stylesheet" href="/js/leaflet/leaflet.css">
    <?php endif; ?>
    <script>
        window.GRAN_I18N = <?= $jsMessagesJson !== false ? $jsMessagesJson : '{}' ?>;
        window.GRAN_LOCALE = <?= json_encode((string) $locale, JSON_UNESCAPED_UNICODE) ?>;
    </script>
</head>
<body>
    <a class="skip-link" href="#tresc"><?= $e('app.skip') ?></a>
    <?php require __DIR__ . '/nav.html.php'; ?>
    <div id="tresc">
    <?= $content ?>
    </div>
    <footer class="site-footer">
        <p class="logo"><?= $e('app.name') ?></p>
        <p><?= $e('footer.lead') ?></p>
        <p><?= $e('footer.note') ?></p>
    </footer>
    <script src="/js/theme.js" defer></script>
    <script src="/js/forms.js" defer></script>
    <?php if (!empty($includeTrailFilters)): ?>
        <script src="/js/trails-filter.js" defer></script>
    <?php endif; ?>
    <?php if (!empty($includeMap)): ?>
        <script src="/js/leaflet/leaflet.js" defer></script>
        <script src="/js/trail-map.js" defer></script>
    <?php endif; ?>
</body>
</html>
