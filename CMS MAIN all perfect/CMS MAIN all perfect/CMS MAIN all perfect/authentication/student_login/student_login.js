function toggleForm(type) {
    const studentBtn = document.getElementById('studentBtn');
    const facultyBtn = document.getElementById('facultyBtn');
    const toggleContainer = document.getElementById('toggleContainer');
    const studentForm = document.getElementById('studentForm');
    const facultyForm = document.getElementById('facultyForm');

    if (type === 'student') {
        studentBtn.classList.add('active');
        studentBtn.setAttribute('aria-selected', 'true');
        facultyBtn.classList.remove('active');
        facultyBtn.setAttribute('aria-selected', 'false');
        toggleContainer.classList.remove('faculty-active');

        studentForm.style.display = 'block';
        facultyForm.style.display = 'none';
    } else {
        facultyBtn.classList.add('active');
        facultyBtn.setAttribute('aria-selected', 'true');
        studentBtn.classList.remove('active');
        studentBtn.setAttribute('aria-selected', 'false');
        toggleContainer.classList.add('faculty-active');

        studentForm.style.display = 'none';
        facultyForm.style.display = 'block';
    }
}

// Student Login Handler
document.getElementById('studentForm').addEventListener('submit', function (e) {
    

    const btn = document.getElementById('studentSubmitBtn');
    const span = btn.querySelector('span');
    const icon = btn.querySelector('i');

    const originalText = span.textContent;
    const originalIconClass = icon.className;

    // Switch to processing mode
    btn.disabled = true;
    span.textContent = 'Authenticating...';
    icon.className = 'bx bx-loader-alt bx-spin';

    setTimeout(() => {
        // Switch to success mode
        
        icon.className = 'bx bx-check';
        btn.classList.add('success');

        // Redirect to student dashboard after success
        setTimeout(() => {
           
        }, 1000);
    }, 1500);
});

// Faculty Login Handler
document.getElementById('facultyForm').addEventListener('submit', function (e) {
    

    const btn = document.getElementById('facultySubmitBtn');
    const span = btn.querySelector('span');
    const icon = btn.querySelector('i');

    const originalText = span.textContent;
    const originalIconClass = icon.className;

    // Switch to processing mode
    btn.disabled = true;
    span.textContent = 'Authenticating...';
    icon.className = 'bx bx-loader-alt bx-spin';

    setTimeout(() => {
        // Switch to success mode
        span.textContent = 'Access Granted';
        icon.className = 'bx bx-check';
        btn.classList.add('success');

        // Show message for faculty dashboard (not implemented yet)
        setTimeout(() => {
            alert('Faculty dashboard is under development. Please contact administrator.');
            // Reset the form
            span.textContent = originalText;
            icon.className = originalIconClass;
            btn.classList.remove('success');
            btn.disabled = false;
            // Reset form fields
            document.getElementById('facultyForm').reset();
            // Switch back to student form
            toggleForm('student');
        }, 2000);
    }, 1500);
});