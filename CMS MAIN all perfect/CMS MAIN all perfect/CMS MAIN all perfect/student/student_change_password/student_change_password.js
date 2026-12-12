document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('changePasswordForm');
    const newPasswordInput = document.getElementById('newPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const matchError = document.getElementById('matchError');
    const toggleButtons = document.querySelectorAll('.toggle-password');
    const successMessage = document.getElementById('successMessage');

    // Sidebar elements
    const sidebar = document.getElementById('sidebar');
    const openSidebarBtn = document.getElementById('openSidebar');
    const closeSidebarBtn = document.getElementById('closeSidebar');
    const body = document.body;

    if (openSidebarBtn && sidebar) {
        openSidebarBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('closed');
            body.classList.toggle('sidebar-closed');
        });
    }

    // Password Strength indicator elements
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');

    // Toggle password visibility
    toggleButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Check Password Strength
    newPasswordInput.addEventListener('input', function () {
        const password = this.value;
        let strength = 0;

        // Reset if empty
        if (password.length === 0) {
            strengthBar.style.width = '0%';
            strengthText.textContent = 'Password strength';
            strengthText.style.color = 'var(--text-muted)';
            return;
        }

        // Length check
        if (password.length > 5) strength += 1;
        if (password.length > 8) strength += 1;

        // Character variety check
        if (password.match(/[a-z]+/)) strength += 1;
        if (password.match(/[A-Z]+/)) strength += 1;
        if (password.match(/[0-9]+/)) strength += 1;
        if (password.match(/[$@#&!]+/)) strength += 1;

        updateStrengthUI(strength);
        validateMatch();
    });

    // Validate Password Match
    confirmPasswordInput.addEventListener('input', validateMatch);

    function validateMatch() {
        if (confirmPasswordInput.value.length === 0) {
            matchError.classList.remove('show-error');
            return true;
        }

        if (newPasswordInput.value !== confirmPasswordInput.value) {
            matchError.classList.add('show-error');
            confirmPasswordInput.style.borderColor = 'var(--danger)';
            return false;
        } else {
            matchError.classList.remove('show-error');
            confirmPasswordInput.style.borderColor = 'var(--success)';
            return true;
        }
    }

    // Update Strength UI based on score
    function updateStrengthUI(score) {
        if (score <= 2) {
            strengthBar.style.width = '33%';
            strengthBar.style.backgroundColor = 'var(--danger)';
            strengthText.textContent = 'Weak';
            strengthText.style.color = 'var(--danger)';
            newPasswordInput.style.borderColor = 'var(--danger)';
        } else if (score <= 4) {
            strengthBar.style.width = '66%';
            strengthBar.style.backgroundColor = 'var(--warning)';
            strengthText.textContent = 'Medium';
            strengthText.style.color = 'var(--warning)';
            newPasswordInput.style.borderColor = 'var(--warning)';
        } else {
            strengthBar.style.width = '100%';
            strengthBar.style.backgroundColor = 'var(--success)';
            strengthText.textContent = 'Strong';
            strengthText.style.color = 'var(--success)';
            newPasswordInput.style.borderColor = 'var(--success)';
        }
    }
});
