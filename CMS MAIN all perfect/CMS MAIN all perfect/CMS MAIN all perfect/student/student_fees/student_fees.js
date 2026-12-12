
function openPaymentModal() {
    document.getElementById('paymentModal').classList.add('active');
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.remove('active');
}

function processPayment(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const method = formData.get('payment_method');
    if (method) {
        alert('Initiating payment via ' + method.toUpperCase() + ' for $2,500.00...');
        closePaymentModal();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const menuBtn = document.getElementById('menuBtn');
    const closeBtn = document.getElementById('closeSidebar');

    // Ensure sidebar is hidden on mobile / small screens by default
    if (window.innerWidth <= 768) {
        sidebar.classList.add('closed');
        document.body.classList.add('sidebar-closed');
    }

    const toggleSidebar = () => {
        sidebar.classList.toggle('closed');
        document.body.classList.toggle('sidebar-closed');
    };

    if (menuBtn) {
        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleSidebar();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.add('closed');
            document.body.classList.add('sidebar-closed');
        });
    }
});

