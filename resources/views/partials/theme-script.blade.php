    <script>
        (function () {
            var key = 'theme';
            function systemTheme() {
                return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
            }
            function storedTheme() {
                try {
                    var value = localStorage.getItem(key);
                    return value === 'light' || value === 'dark' ? value : null;
                } catch (e) {
                    return null;
                }
            }
            function apply(theme) {
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.style.colorScheme = theme;
                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', theme === 'light' ? '#f4f1ea' : '#08090c');
            }
            function active() {
                return document.documentElement.getAttribute('data-theme') || systemTheme();
            }
            apply(storedTheme() || systemTheme());
            window.__toggleTheme = function () {
                var next = active() === 'light' ? 'dark' : 'light';
                try { localStorage.setItem(key, next); } catch (e) {}
                apply(next);
            };
            var media = window.matchMedia('(prefers-color-scheme: light)');
            if (media.addEventListener) {
                media.addEventListener('change', function () {
                    if (!storedTheme()) apply(systemTheme());
                });
            }
        })();
    </script>
