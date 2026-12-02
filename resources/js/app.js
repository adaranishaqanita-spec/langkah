const THEME_KEY = 'langkah-theme';

function isDark() {
    return document.documentElement.classList.contains('dark');
}

function syncThemeButtons() {
    const dark = isDark();

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(dark));
        button.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');

        button.querySelectorAll('[data-theme-icon]').forEach((icon) => {
            const active = icon.dataset.themeIcon === (dark ? 'moon' : 'sun');
            icon.classList.toggle('hidden', !active);
        });
    });
}

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const dark = !isDark();

        document.documentElement.classList.toggle('dark', dark);

        try {
            localStorage.setItem(THEME_KEY, dark ? 'dark' : 'light');
        } catch (error) {
            // Tema tetap berjalan untuk sesi ini meski penyimpanan diblokir.
        }

        syncThemeButtons();
    });
});

syncThemeButtons();
