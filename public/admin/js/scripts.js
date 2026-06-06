document.addEventListener('DOMContentLoaded', function () {

    // Mobile Sidebar
    const toggler = document.querySelector('.navbar-toggler');
    const sidebar = document.querySelector('.sidebar');

    if (toggler && sidebar) {
        toggler.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }

    // Desktop Sidebar
    const toggleSidebar = document.getElementById('toggleSidebar');
    const sidebarElement = document.getElementById('sidebar');

    if (toggleSidebar && sidebarElement) {
        toggleSidebar.addEventListener('click', function () {
            sidebarElement.classList.toggle('d-none');
        });
    }

});
