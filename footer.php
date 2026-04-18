            </div>
        </div>
    </main>

    <script>
        const htmlDoc = document.documentElement;
        const themeIcon = document.getElementById('theme-icon');
        const sunIcon = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>`;
        const moonIcon = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>`;
        function applyTheme(isDark) {
            if (isDark) { htmlDoc.classList.add('dark'); htmlDoc.classList.remove('light'); themeIcon.innerHTML = sunIcon; }
            else { htmlDoc.classList.add('light'); htmlDoc.classList.remove('dark'); themeIcon.innerHTML = moonIcon; }
        }
        function toggleTheme() {
            const isDark = htmlDoc.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'light' : 'dark');
            applyTheme(!isDark);
        }
        const savedTheme = localStorage.getItem('theme') || 'dark';
        applyTheme(savedTheme === 'dark');

        function updateMoscowTime() {
            const timeEl = document.getElementById('moscow-time');
            if (timeEl) { const now = new Date(); timeEl.textContent = now.toLocaleTimeString('ru-RU', { timeZone: 'Europe/Moscow', hour: '2-digit', minute: '2-digit' }); }
        }
        setInterval(updateMoscowTime, 1000); updateMoscowTime();
        function toggleSidebar() {
            document.getElementById('mobile-sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.toggle('hidden');
        }
    </script>
</body>
</html>
