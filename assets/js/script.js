document.addEventListener("DOMContentLoaded", () => {
    // Fade in effect on load
    document.body.style.opacity = 1;

    // Update Header Title based on active sidebar item
    const activeLink = document.querySelector('.sidebar-nav a.active span');
    const pageTitle = document.getElementById('page-title');
    
    if(activeLink && pageTitle) {
        pageTitle.textContent = activeLink.textContent;
    }

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    }

    // Generic Table Search Filter
    const setupTableSearch = (inputId, tableBodyId) => {
        const searchInput = document.getElementById(inputId);
        const tableBody = document.getElementById(tableBodyId);

        if (searchInput && tableBody) {
            searchInput.addEventListener('input', function() {
                const filter = this.value.toLowerCase();
                const rows = tableBody.querySelectorAll('tr');

                rows.forEach(row => {
                    const textContent = row.textContent.toLowerCase();
                    if (textContent.includes(filter)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    };

    // Initialize searches
    setupTableSearch('studentSearch', 'studentTableBody');
    setupTableSearch('roomSearch', 'roomsTableBody');
    setupTableSearch('allocationSearch', 'allocationsTableBody');
});
