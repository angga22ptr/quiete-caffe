document.addEventListener('DOMContentLoaded', function () {

    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');

    // Sidebar
    sidebarToggle.addEventListener('click', function () {

        if (window.innerWidth <= 992) {

            document.body.classList.toggle('sidebar-open');

        } else {

            document.body.classList.toggle('sidebar-collapsed');

        }

    });

    sidebarOverlay.addEventListener('click', function () {

        document.body.classList.remove('sidebar-open');

    });

    window.addEventListener('resize', function () {

        document.body.classList.remove('sidebar-open');

        if (window.innerWidth <= 992) {
            document.body.classList.remove('sidebar-collapsed');
        }

    });

    // Dark mode dan light mode
    function setTheme(theme) {

        document.documentElement.dataset.theme = theme;

        try {
            localStorage.setItem('quiete_theme', theme);
        } catch (e) {}

        themeIcon.className = theme === 'dark'
            ? 'fa-solid fa-sun'
            : 'fa-solid fa-moon';

    }

    setTheme(document.documentElement.dataset.theme || 'light');

    themeToggle.addEventListener('click', function () {

        const currentTheme = document.documentElement.dataset.theme;

        setTheme(currentTheme === 'dark' ? 'light' : 'dark');

    });

    // Menu yang belum dikembangkan
    document.querySelectorAll('[data-coming-soon]').forEach(function (menu) {

        menu.addEventListener('click', function (event) {

            event.preventDefault();

            alert('Menu ini sedang dalam tahap pengembangan.');

        });

    });

});