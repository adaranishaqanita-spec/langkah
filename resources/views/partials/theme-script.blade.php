<script>
    (function () {
        try {
            var stored = localStorage.getItem('langkah-theme');
            var dark = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
        } catch (error) {
            // Biarkan tema bawaan jika penyimpanan tidak tersedia.
        }
    })();
</script>
