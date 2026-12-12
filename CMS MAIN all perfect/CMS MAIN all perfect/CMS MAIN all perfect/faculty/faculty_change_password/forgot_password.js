/* ============================================================
   Forgot Password – Full Flow
   Steps: Email → OTP Verify → New Password → Success

   Email delivery uses EmailJS (https://www.emailjs.com/).
   Replace the three constants below with your own credentials.
   ============================================================ */

// ── EmailJS Configuration ────────────────────────────────────
// Sign up at https://www.emailjs.com/ (free plan: 200 emails/month)
// Then create a Service, an Email Template, and copy the IDs here.
const EMAILJS_PUBLIC_KEY  = 'YOUR_PUBLIC_KEY';   // Account → API Keys
const EMAILJS_SERVICE_ID  = 'YOUR_SERVICE_ID';   // Email Services
const EMAILJS_TEMPLATE_ID = 'YOUR_TEMPLATE_ID';  // Email Templates
// ─────────────────────────────────────────────────────────────

// Demo mode: when EmailJS is not configured we show the OTP in a toast
// so you can test the full flow without setting up email.
const DEMO_MODE = (EMAILJS_PUBLIC_KEY === 'YOUR_PUBLIC_KEY');

// ── App State ────────────────────────────────────────────────
let generatedOtp     = '';
let userEmail        = '';
let countdownTimer   = null;
let otpExpired       = false;

// In-memory "password store" (maps email → password).
// A real system would communicate with a backend instead.
const passwordStore  = {};

// ── DOM Ready ────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {

    // Initialise EmailJS if credentials are provided
    if (!DEMO_MODE) {
        emailjs.init(EMAILJS_PUBLIC_KEY);
    }

    initOtpBoxes();
    initPasswordFields();
    initForms();
});

/* ============================================================
   STEP 1 – Email Form
   ============================================================ */
function initForms() {
    // ── Step 1: Send OTP ──────────────────────────────────────
    document.getElementById('emailForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const input = document.getElementById('emailInput');
        const err   = document.getElementById('emailError');
        const btn   = document.getElementById('sendOtpBtn');

        clearError(input, err);

        const email = input.value.trim().toLowerCase();

        if (!email) {
            showError(input, err, 'Please enter your email address.');
            return;
        }
        if (!isValidEmail(email)) {
            showError(input, err, 'Please enter a valid email address.');
            return;
        }

        // Generate OTP & store state
        generatedOtp = generateOtp();
        userEmail    = email;
        otpExpired   = false;

        // Button loading state
        setBtnLoading(btn, 'Sending Code…');

        try {
            await sendOtpEmail(email, generatedOtp);

            setBtnIdle(btn, 'Send Verification Code', 'fa-paper-plane');
            goToStep(2);
            document.getElementById('emailDisplay').textContent = maskEmail(email);
            startCountdown(300); // 5 minutes

            if (DEMO_MODE) {
                showToast('info', 'Demo Mode',
                    `OTP is: ${generatedOtp}  (EmailJS not configured – shown here for testing)`);
            } else {
                showToast('success', 'Code Sent!',
                    `A 6-digit verification code was sent to ${maskEmail(email)}.`);
            }
        } catch (sendError) {
            console.error('EmailJS error:', sendError);
            setBtnIdle(btn, 'Send Verification Code', 'fa-paper-plane');
            // Fall back to demo mode even if config is set but fails
            showToast('info', 'Demo Mode Active',
                `Could not send email. OTP for testing: ${generatedOtp}`);
            goToStep(2);
            document.getElementById('emailDisplay').textContent = maskEmail(email);
            startCountdown(300);
        }
    });

    // ── Step 2: Verify OTP ────────────────────────────────────
    document.getElementById('otpForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const otpError = document.getElementById('otpError');
        const btn      = document.getElementById('verifyOtpBtn');
        otpError.textContent = '';

        if (otpExpired) {
            otpError.textContent = 'The code has expired. Please request a new one.';
            shakeOtpBoxes();
            return;
        }

        const enteredOtp = getOtpValue();

        if (enteredOtp.length < 6) {
            otpError.textContent = 'Please enter all 6 digits.';
            shakeOtpBoxes();
            return;
        }

        if (enteredOtp !== generatedOtp) {
            otpError.textContent = 'Incorrect code. Please try again.';
            shakeOtpBoxes();
            clearOtpBoxes();
            return;
        }

        // OTP correct!
        setBtnLoading(btn, 'Verifying…');
        clearInterval(countdownTimer);

        setTimeout(() => {
            setBtnIdle(btn, 'Verify Code', 'fa-check-double');
            showToast('success', 'Verified!', 'Your identity has been confirmed.');
            goToStep(3);
        }, 800);
    });

    // Back to email from OTP screen
    document.getElementById('backToEmail').addEventListener('click', () => {
        clearInterval(countdownTimer);
        goToStep(1);
    });

    // Resend OTP
    document.getElementById('resendBtn').addEventListener('click', async () => {
        const btn = document.getElementById('resendBtn');
        btn.disabled = true;
        btn.textContent = 'Sending…';

        generatedOtp = generateOtp();
        otpExpired   = false;
        clearOtpBoxes();
        document.getElementById('otpError').textContent = '';

        try {
            await sendOtpEmail(userEmail, generatedOtp);
            showToast(DEMO_MODE ? 'info' : 'success',
                DEMO_MODE ? 'Demo Mode' : 'Code Resent!',
                DEMO_MODE
                    ? `New OTP: ${generatedOtp}`
                    : `A new code was sent to ${maskEmail(userEmail)}.`);
        } catch {
            showToast('info', 'Demo Mode', `New OTP: ${generatedOtp}`);
        }

        btn.textContent = 'Resend OTP';
        startCountdown(300);
    });

    // ── Step 3: Set New Password ──────────────────────────────
    document.getElementById('newPasswordForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const newPwd     = document.getElementById('newPassword').value;
        const confirmPwd = document.getElementById('confirmPassword').value;
        const matchErr   = document.getElementById('matchError');
        const btn        = document.getElementById('resetBtn');

        matchErr.textContent = '';

        if (!validatePasswordStrength(newPwd)) {
            showToast('warning', 'Weak Password', 'Please meet all the password requirements.');
            return;
        }

        if (newPwd !== confirmPwd) {
            matchErr.textContent = 'Passwords do not match.';
            document.getElementById('confirmPassword').classList.add('input-error');
            return;
        }

        // Save the new password (keyed by email)
        passwordStore[userEmail] = newPwd;

        // Also update localStorage entry if one exists (supports the change-password page)
        const storedUsers = JSON.parse(localStorage.getItem('facultyUsers') || '{}');
        if (storedUsers[userEmail]) {
            storedUsers[userEmail].password = newPwd;
        } else {
            storedUsers[userEmail] = { password: newPwd };
        }
        localStorage.setItem('facultyUsers', JSON.stringify(storedUsers));

        // Universal key used by the change-password page
        localStorage.setItem('faculty_password', newPwd);

        setBtnLoading(btn, 'Saving Password…');

        setTimeout(() => {
            setBtnIdle(btn, 'Reset Password', 'fa-arrow-right');
            goToStep(4);
            startRedirectCountdown(5);
        }, 1200);
    });
}

/* ============================================================
   OTP Helpers
   ============================================================ */
function initOtpBoxes() {
    const boxes = document.querySelectorAll('.otp-box');

    boxes.forEach((box, idx) => {
        // Only allow digits
        box.addEventListener('keypress', (e) => {
            if (!/[0-9]/.test(e.key)) e.preventDefault();
        });

        box.addEventListener('input', (e) => {
            // Strip non-digits (handles paste on some mobiles)
            box.value = box.value.replace(/[^0-9]/g, '').slice(-1);

            if (box.value) {
                box.classList.add('otp-filled');
                if (idx < boxes.length - 1) boxes[idx + 1].focus();
            } else {
                box.classList.remove('otp-filled');
            }
        });

        box.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace') {
                if (!box.value && idx > 0) {
                    boxes[idx - 1].value = '';
                    boxes[idx - 1].classList.remove('otp-filled');
                    boxes[idx - 1].focus();
                } else {
                    box.classList.remove('otp-filled');
                }
            }
            if (e.key === 'ArrowLeft' && idx > 0) boxes[idx - 1].focus();
            if (e.key === 'ArrowRight' && idx < boxes.length - 1) boxes[idx + 1].focus();
        });

        // Handle paste into any OTP box
        box.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData)
                .getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            pasted.split('').forEach((ch, i) => {
                if (boxes[i]) {
                    boxes[i].value = ch;
                    boxes[i].classList.add('otp-filled');
                }
            });
            const lastFilled = Math.min(pasted.length, boxes.length - 1);
            boxes[lastFilled].focus();
        });
    });
}

function getOtpValue() {
    return Array.from(document.querySelectorAll('.otp-box'))
        .map(b => b.value).join('');
}

function clearOtpBoxes() {
    document.querySelectorAll('.otp-box').forEach(b => {
        b.value = '';
        b.classList.remove('otp-filled', 'otp-error');
    });
    document.querySelectorAll('.otp-box')[0]?.focus();
}

function shakeOtpBoxes() {
    document.querySelectorAll('.otp-box').forEach(b => {
        b.classList.add('otp-error');
        b.addEventListener('animationend', () => b.classList.remove('otp-error'), { once: true });
    });
}

/* ============================================================
   Password Fields
   ============================================================ */
function initPasswordFields() {
    // Toggle visibility buttons
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.closest('.input-wrapper').querySelector('input');
            const icon  = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // Strength meter
    document.getElementById('newPassword').addEventListener('input', function () {
        updateStrength(this.value);
        // Re-check match if confirm has a value
        const c = document.getElementById('confirmPassword');
        if (c.value) validateMatch();
    });

    document.getElementById('confirmPassword').addEventListener('input', () => {
        validateMatch();
        document.getElementById('confirmPassword').classList.remove('input-error');
    });
}

function updateStrength(pwd) {
    const bar  = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');

    const reqs = getRequirements(pwd);
    updateRequirementUI(reqs);

    const metCount = Object.values(reqs).filter(Boolean).length;

    if (pwd.length === 0) {
        bar.style.width = '0%';
        text.textContent = 'Password strength';
        text.style.color = 'var(--text-muted)';
        return;
    }

    if (metCount <= 1) {
        bar.style.width = '20%';
        bar.style.background = 'var(--danger)';
        text.textContent = 'Very Weak';
        text.style.color = 'var(--danger)';
    } else if (metCount === 2) {
        bar.style.width = '40%';
        bar.style.background = 'var(--danger)';
        text.textContent = 'Weak';
        text.style.color = 'var(--danger)';
    } else if (metCount === 3) {
        bar.style.width = '65%';
        bar.style.background = 'var(--warning)';
        text.textContent = 'Medium';
        text.style.color = 'var(--warning)';
    } else {
        bar.style.width = '100%';
        bar.style.background = 'var(--success)';
        text.textContent = 'Strong 🔒';
        text.style.color = 'var(--success)';
    }
}

function getRequirements(pwd) {
    return {
        len:     pwd.length >= 8,
        upper:   /[A-Z]/.test(pwd),
        num:     /[0-9]/.test(pwd),
        special: /[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]/.test(pwd)
    };
}

function updateRequirementUI(reqs) {
    const map = {
        len:     'req-len',
        upper:   'req-upper',
        num:     'req-num',
        special: 'req-special'
    };
    for (const [key, id] of Object.entries(map)) {
        const el = document.getElementById(id);
        if (!el) continue;
        if (reqs[key]) {
            el.classList.add('met');
        } else {
            el.classList.remove('met');
            // Restore xmark icon
            const icon = el.querySelector('i');
            if (icon && !icon.className.includes('fa-circle-check')) {
                icon.className = 'fa-solid fa-circle-xmark';
            }
        }
    }
}

function validatePasswordStrength(pwd) {
    const r = getRequirements(pwd);
    return r.len && r.upper && r.num && r.special;
}

function validateMatch() {
    const np = document.getElementById('newPassword').value;
    const cp = document.getElementById('confirmPassword').value;
    const err = document.getElementById('matchError');

    if (!cp) { err.textContent = ''; return true; }
    if (np !== cp) {
        err.textContent = 'Passwords do not match.';
        return false;
    }
    err.textContent = '';
    return true;
}

/* ============================================================
   Countdown Timer
   ============================================================ */
function startCountdown(seconds) {
    clearInterval(countdownTimer);
    const resendBtn   = document.getElementById('resendBtn');
    const countdownEl = document.getElementById('countdown');
    const timerVal    = countdownEl;

    resendBtn.disabled = true;
    resendBtn.textContent = 'Resend OTP';
    timerVal.classList.remove('expired');
    otpExpired = false;

    let remaining = seconds;

    function tick() {
        const m = String(Math.floor(remaining / 60)).padStart(2, '0');
        const s = String(remaining % 60).padStart(2, '0');
        countdownEl.textContent = `${m}:${s}`;

        if (remaining <= 0) {
            clearInterval(countdownTimer);
            countdownEl.textContent = 'Expired';
            timerVal.classList.add('expired');
            resendBtn.disabled = false;
            otpExpired = true;
        }
        remaining--;
    }

    tick();
    countdownTimer = setInterval(tick, 1000);
}

function startRedirectCountdown(seconds) {
    let remaining = seconds;
    const el = document.getElementById('redirectCountdown');
    if (!el) return;

    el.textContent = remaining;
    const t = setInterval(() => {
        remaining--;
        if (el) el.textContent = remaining;
        if (remaining <= 0) {
            clearInterval(t);
            window.location.href = 'faculty_change_password.html';
        }
    }, 1000);
}

/* ============================================================
   Step Navigation (animated)
   ============================================================ */
function goToStep(step) {
    const panels = {
        1: 'stepEmail',
        2: 'stepOtp',
        3: 'stepNewPassword',
        4: 'stepSuccess'
    };

    // Hide all panels
    document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));

    // Show target panel
    const targetPanel = document.getElementById(panels[step]);
    if (targetPanel) targetPanel.classList.add('active');

    // Hide indicator on success screen
    const indicator = document.getElementById('stepIndicator');
    indicator.style.display = (step === 4) ? 'none' : 'flex';

    // Update dots & lines
    updateStepIndicator(step);

    // Focus first input in the new panel
    setTimeout(() => {
        if (step === 2) document.getElementById('otp0')?.focus();
        if (step === 3) document.getElementById('newPassword')?.focus();
    }, 100);

    // Scroll to top of card
    document.getElementById('mainCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function updateStepIndicator(currentStep) {
    const dots  = [document.getElementById('dot1'), document.getElementById('dot2'), document.getElementById('dot3')];
    const lines = [document.getElementById('line1'), document.getElementById('line2')];

    dots.forEach((dot, i) => {
        const stepNum = i + 1;
        dot.classList.remove('active', 'completed');
        if (stepNum < currentStep) dot.classList.add('completed');
        if (stepNum === currentStep) dot.classList.add('active');
    });

    lines.forEach((line, i) => {
        const lineNum = i + 1;
        if (lineNum < currentStep) {
            line.classList.add('filled');
        } else {
            line.classList.remove('filled');
        }
    });
}

/* ============================================================
   EmailJS – Send OTP
   ============================================================ */
async function sendOtpEmail(toEmail, otp) {
    if (DEMO_MODE) {
        // Simulate network delay in demo mode
        await new Promise(r => setTimeout(r, 900));
        return;
    }

    // EmailJS template variables – make sure your template uses
    // {{to_email}}, {{otp}}, and {{expiry_time}} in its body.
    const templateParams = {
        to_email:    toEmail,
        otp:         otp,
        expiry_time: '5 minutes',
        from_name:   'PPG Faculty Portal'
    };

    return emailjs.send(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, templateParams);
}

/* ============================================================
   Utilities
   ============================================================ */
function generateOtp() {
    // Cryptographically random 6-digit OTP
    if (window.crypto && window.crypto.getRandomValues) {
        const arr = new Uint32Array(1);
        window.crypto.getRandomValues(arr);
        return String(100000 + (arr[0] % 900000));
    }
    return String(Math.floor(100000 + Math.random() * 900000));
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email);
}

function maskEmail(email) {
    const [user, domain] = email.split('@');
    const visible = user.slice(0, Math.min(3, user.length));
    return `${visible}${'*'.repeat(Math.max(0, user.length - 3))}@${domain}`;
}

function showError(input, errEl, msg) {
    input.classList.add('input-error');
    errEl.textContent = msg;
}

function clearError(input, errEl) {
    input.classList.remove('input-error');
    errEl.textContent = '';
}

function setBtnLoading(btn, text) {
    btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i><span>${text}</span>`;
    btn.disabled = true;
}

function setBtnIdle(btn, text, icon) {
    btn.innerHTML = `<span>${text}</span><i class="fa-solid ${icon}"></i>`;
    btn.disabled = false;
}

/* ============================================================
   Toast Notifications
   ============================================================ */
let toastTimeout = null;

function showToast(type, title, message, duration = 5000) {
    const toast     = document.getElementById('toast');
    const toastIcon = document.getElementById('toastIcon');
    const toastTitle = document.getElementById('toastTitle');
    const toastMsg  = document.getElementById('toastMsg');

    const icons = {
        success: '<i class="fa-solid fa-circle-check"></i>',
        error:   '<i class="fa-solid fa-circle-xmark"></i>',
        info:    '<i class="fa-solid fa-circle-info"></i>',
        warning: '<i class="fa-solid fa-triangle-exclamation"></i>'
    };

    toastIcon.className = `toast-icon ${type}`;
    toastIcon.innerHTML = icons[type] || icons.info;
    toastTitle.textContent = title;
    toastMsg.textContent   = message;

    toast.classList.add('show');
    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(hideToast, duration);
}

function hideToast() {
    document.getElementById('toast').classList.remove('show');
}
