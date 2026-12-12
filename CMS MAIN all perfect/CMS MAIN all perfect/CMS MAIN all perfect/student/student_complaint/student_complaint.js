document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('complaintForm');
    const resetBtn = document.getElementById('resetBtn');
    const submitBtn = form.querySelector('.btn-primary');

    // Notification elements
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationsDropdown = document.getElementById('notificationsDropdown');

    // Notification dropdown toggle
    if (notificationBtn && notificationsDropdown) {
        notificationBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            notificationsDropdown.classList.toggle('show');
        });

        // Close notification dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!notificationBtn.contains(e.target) && !notificationsDropdown.contains(e.target)) {
                notificationsDropdown.classList.remove('show');
            }
        });
    }

    // File upload validation
    const evidenceInput = document.getElementById('evidence');
    if (evidenceInput) {
        evidenceInput.addEventListener('change', function() {
            const files = this.files;
            const maxFiles = 5;
            const maxSize = 10 * 1024 * 1024; // 10MB

            if (files.length > maxFiles) {
                alert('You can upload a maximum of 5 files.');
                this.value = '';
                return;
            }

            for (let file of files) {
                if (file.size > maxSize) {
                    alert(`File "${file.name}" is too large. Maximum size is 10MB.`);
                    this.value = '';
                    return;
                }
            }
        });
    }

    // Reset form
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            form.reset();
            // Reset any custom styling
            const inputs = form.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.style.borderColor = '';
            });
        });
    }

    // Form validation
    function validateForm() {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.style.borderColor = 'var(--danger, #ef4444)';
                isValid = false;
            } else {
                field.style.borderColor = 'var(--success, #10b981)';
            }
        });

        // Validate description length
        const description = document.getElementById('description');
        if (description && description.value.trim().length < 10) {
            description.style.borderColor = 'var(--danger, #ef4444)';
            alert('Please provide a more detailed description (at least 10 characters).');
            isValid = false;
        }

        return isValid;
    }

    // Form submission
    form.addEventListener('submit', (e) => {
        e.preventDefault();

        if (!validateForm()) {
            return;
        }

        // Show loading state
        const originalText = submitBtn.textContent;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.7';

        // Simulate API call
        setTimeout(() => {
            // Show success message
            const formContainer = form.parentElement;
            formContainer.innerHTML = `
                <div class="success-message" style="text-align: center; padding: 2rem;">
                    <div style="font-size: 4rem; color: var(--success, #10b981); margin-bottom: 1rem;">
                        <i class="fa-solid fa-check-circle"></i>
                    </div>
                    <h3 style="color: var(--success, #10b981); margin-bottom: 1rem;">Complaint Submitted Successfully!</h3>
                    <p style="color: var(--text-muted, #6b7280); margin-bottom: 2rem;">
                        Your complaint has been received and is being reviewed. You will be notified of any updates via your preferred contact method.
                    </p>
                    <div style="background: var(--clay-bg, #f8fafc); padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
                        <h4 style="margin-bottom: 0.5rem;">Complaint Details:</h4>
                        <p><strong>Type:</strong> ${document.getElementById('complaintType').options[document.getElementById('complaintType').selectedIndex].text}</p>
                        <p><strong>Priority:</strong> ${document.getElementById('priority').options[document.getElementById('priority').selectedIndex].text}</p>
                        <p><strong>Subject:</strong> ${document.getElementById('subject').value}</p>
                        <p><strong>Reference ID:</strong> CMP-${Date.now()}</p>
                    </div>
                    <button onclick="location.reload()" class="btn-primary clay-inner" style="background: var(--primary, #3b82f6); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 6px; cursor: pointer;">
                        Submit Another Complaint
                    </button>
                </div>
            `;
        }, 2000);
    });
});