<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    ?>
    <link rel="stylesheet" href="/css/style.css?v=<?= htmlspecialchars($styleVersion, ENT_QUOTES, 'UTF-8') ?>">
    <?php if (!empty($includeMap)): ?>
        <link rel="stylesheet" href="/js/leaflet/leaflet.css">
    <?php endif; ?>
</head>
<body>
    <a class="skip-link" href="#tresc">Przejdź do treści</a>
    <?php require __DIR__ . '/nav.html.php'; ?>
    <div id="tresc">
    <?= $content ?>
    </div>
    <footer class="site-footer">
        <p class="logo">Grań</p>
        <p>Szlaki, cruxy i schroniska w polskich Tatrach.</p>
        <p>Zawrócenie ze szlaku to rozsądna decyzja, nie porażka.</p>
    </footer>
    <script src="/js/theme.js" defer></script>
    <script src="/js/forms.js" defer></script>
    <?php if (!empty($includeMap)): ?>
        <script src="/js/leaflet/leaflet.js" defer></script>
        <script src="/js/trail-map.js" defer></script>
    <?php endif; ?>
</body>
</html>
