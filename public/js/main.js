document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const topNavbar = document.getElementById('topNavbar');
    const mainContent = document.getElementById('mainContent');

    if (!sidebar || !sidebarToggle) return;

    function closeSidebar() {
        sidebar.classList.add('collapsed');
        topNavbar.classList.add('expanded');
        mainContent.classList.add('expanded');
    }

    function openSidebar() {
        sidebar.classList.remove('collapsed');
        topNavbar.classList.remove('expanded');
        mainContent.classList.remove('expanded');
    }

    sidebarToggle.addEventListener('click', function () {
        if (sidebar.classList.contains('collapsed')) {
            openSidebar();
        } else {
            closeSidebar();
        }
    });

    document.addEventListener('click', function (event) {
        const isMobile = window.innerWidth < 768;

        if (isMobile) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggle = sidebarToggle.contains(event.target);

            if (!isClickInsideSidebar && !isClickOnToggle) {
                closeSidebar();
            }
        }
    });

});