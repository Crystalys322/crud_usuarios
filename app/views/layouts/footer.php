</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (() => {
        const savedTheme = localStorage.getItem('adminpro_theme') || 'light';
        if (savedTheme === 'dark') {
            document.body.classList.add('theme-dark');
        }

        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            const syncThemeIcon = () => {
                themeToggle.innerHTML = document.body.classList.contains('theme-dark')
                    ? '<i class="bi bi-sun"></i>'
                    : '<i class="bi bi-moon-stars"></i>';
            };
            syncThemeIcon();

            themeToggle.addEventListener('click', () => {
                document.body.classList.toggle('theme-dark');
                localStorage.setItem('adminpro_theme', document.body.classList.contains('theme-dark') ? 'dark' : 'light');
                syncThemeIcon();
            });
        }

        const userSearch = document.getElementById('userSearch');
        if (userSearch) {
            userSearch.addEventListener('input', function () {
                const q = this.value.toLowerCase().trim();
                document.querySelectorAll('#usersTable tbody tr').forEach((row) => {
                    row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        }
    })();
</script>
</body>
</html>
