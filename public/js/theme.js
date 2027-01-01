const storageKey = 'theme';
const themeToggle = document.querySelector('.theme-toggle');
const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');

function getCurrentTheme() {
    return document.documentElement.dataset.theme === 'dark'
        ? 'dark'
        : 'light';
}

function getSavedTheme() {
    try {
        const theme = localStorage.getItem(storageKey);
        return theme === 'light' || theme === 'dark' ? theme : null;
    } catch (error) {
        return null;
    }
}

function saveTheme(theme) {
    try {
        localStorage.setItem(storageKey, theme);
    } catch (error) {
        // Motyw nadal działa w bieżącym dokumencie.
    }
}

function syncThemeToggle() {
    if (!themeToggle) {
        return;
    }

    const isDark = getCurrentTheme() === 'dark';
    themeToggle.setAttribute('aria-pressed', String(isDark));
    const messages = window.GRAN_I18N || {};
    themeToggle.setAttribute(
        'aria-label',
        isDark
            ? (messages['js.theme_light'] || 'Włącz jasny motyw')
            : (messages['js.theme_dark'] || 'Włącz ciemny motyw')
    );
}

function setTheme(theme, remember = true) {
    document.documentElement.dataset.theme = theme;

    if (remember) {
        saveTheme(theme);
    }

    syncThemeToggle();
}

themeToggle?.addEventListener('click', () => {
    const nextTheme = getCurrentTheme() === 'dark' ? 'light' : 'dark';
    setTheme(nextTheme);
});

colorSchemeQuery.addEventListener('change', (event) => {
    if (getSavedTheme() !== null) {
        return;
    }

    setTheme(event.matches ? 'dark' : 'light', false);
});

syncThemeToggle();
