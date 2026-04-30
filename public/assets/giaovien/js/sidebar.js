document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById('sidebar-wrapper');
    const btn = document.getElementById('sidebarCollapse');

    if (btn && sidebar) {
        btn.addEventListener('click', function () {
            sidebar.classList.toggle('sidebar-toggled');
        });
    }
});