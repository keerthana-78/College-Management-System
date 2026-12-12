document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('leaveForm');
    const resetBtn = document.getElementById('resetBtn');

    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');
    const totalDaysInput = document.getElementById('totalDays');

    const notificationBtn = document.getElementById('notificationBtn');
    const notificationsDropdown = document.getElementById('notificationsDropdown');

    // Notification toggle
    if (notificationBtn && notificationsDropdown) {
        notificationBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            notificationsDropdown.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!notificationBtn.contains(e.target) && !notificationsDropdown.contains(e.target)) {
                notificationsDropdown.classList.remove('show');
            }
        });
    }

    // Set min date
    const today = new Date().toISOString().split('T')[0];
    startDateInput.min = today;
    endDateInput.min = today;

    // Calculate days
    function calculateTotalDays() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);

        if (startDate && endDate && startDate <= endDate) {
            const diff = endDate - startDate;
            const days = Math.ceil(diff / (1000 * 3600 * 24)) + 1;
            totalDaysInput.value = days;
            return true;
        } else {
            totalDaysInput.value = '';
            return false;
        }
    }

    startDateInput.addEventListener('change', () => {
        endDateInput.min = startDateInput.value;
        calculateTotalDays();
    });

    endDateInput.addEventListener('change', calculateTotalDays);

    // Reset form
    resetBtn.addEventListener('click', () => {
        form.reset();
        totalDaysInput.value = '';
    });

    // Validation
    function validateForm() {
        const requiredFields = form.querySelectorAll('[required]');
        let valid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.style.borderColor = 'red';
                valid = false;
            } else {
                field.style.borderColor = '';
            }
        });

        if (!calculateTotalDays()) {
            alert("Invalid date range");
            valid = false;
        }

        return valid;
    }

    // ✅ IMPORTANT: SUBMIT TO PHP
    form.addEventListener('submit', (e) => {
        if (!validateForm()) {
            e.preventDefault(); // block only if invalid
        }
        // ❌ NO preventDefault here → form will go to PHP
    });
});