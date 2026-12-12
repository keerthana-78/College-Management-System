document.getElementById('resultForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const regNo = document.getElementById('regNo').value;
    const dob = document.getElementById('dob').value;

    // Show loading spinner
    document.getElementById('resultForm').style.display = 'none';
    document.getElementById('loading').style.display = 'block';

    // Simulate API Call delay
    setTimeout(() => {
        document.getElementById('loading').style.display = 'none';

        // Update display with input
        document.getElementById('displayRegNo').textContent = regNo;

        // Show results
        document.getElementById('resultsSection').style.display = 'block';
    }, 1500);
});

// Sidebar functionality
const openSidebar = document.getElementById('openSidebar');
const closeSidebar = document.getElementById('closeSidebar');
const sidebar = document.getElementById('sidebar');

// Auto-close on mobile/tablet by default
if (window.innerWidth <= 1024 && sidebar) {
    sidebar.classList.add('closed');
    document.body.classList.add('sidebar-closed');
}

if (openSidebar && sidebar) {
    openSidebar.addEventListener('click', () => {
        sidebar.classList.toggle('closed');
        document.body.classList.toggle('sidebar-closed');
    });
}

if (closeSidebar && sidebar) {
    closeSidebar.addEventListener('click', () => {
        sidebar.classList.add('closed');
        document.body.classList.add('sidebar-closed');
    });
}
