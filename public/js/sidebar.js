// Toggle sidebar collapse
document.querySelector('.sidebar-toggle')?.addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('collapsed');
    
    // Simpan state di localStorage
    const isCollapsed = document.querySelector('.sidebar').classList.contains('collapsed');
    localStorage.setItem('sidebarCollapsed', isCollapsed);
});

// Responsive behavior
function handleSidebarResponsive() {
    const sidebar = document.querySelector('.sidebar');
    if (!sidebar) return;
    
    if (window.innerWidth <= 992) {
        sidebar.classList.add('collapsed');
    } else {
        // Restore state dari localStorage
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        sidebar.classList.toggle('collapsed', isCollapsed);
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    handleSidebarResponsive();
    
    // Mobile toggle button (contoh: bisa ditambahkan di topbar)
    document.querySelector('.mobile-menu-toggle')?.addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('show');
    });
});

window.addEventListener('resize', handleSidebarResponsive);