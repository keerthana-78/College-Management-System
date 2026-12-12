'use strict';

document.addEventListener('DOMContentLoaded', () => {

    // ================== ICONS ==================
    if (typeof feather !== 'undefined') {
        feather.replace();
    }

    // ================== SIDEBAR ELEMENTS ==================
    // HTML uses id="overlay" (not sidebarBackdrop) — reference correctly
    const sidebar  = document.getElementById('sidebar');
    const menuBtn  = document.getElementById('menuBtn');
    const closeBtn = document.getElementById('closeSidebar');
    const overlay  = document.getElementById('overlay');

    // ================== SIDEBAR FUNCTIONS ==================
    function openSidebar() {
        if (!sidebar) return;
        sidebar.classList.add('open');
        document.body.classList.remove('sidebar-closed');
        if (overlay && window.innerWidth <= 900) {
            overlay.classList.add('active');
        }
    }

    function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('open');
        document.body.classList.add('sidebar-closed');
        if (overlay) overlay.classList.remove('active');
    }

    // ================== SIDEBAR TOGGLE ==================
    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            const isClosed = document.body.classList.contains('sidebar-closed');
            if (isClosed) {
                openSidebar();
            } else {
                closeSidebar();
            }
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    document.addEventListener('click', function (event) {
        if (!sidebar || !menuBtn) return;
        if (!sidebar.contains(event.target) && !menuBtn.contains(event.target) && window.innerWidth < 900) {
            closeSidebar();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 900) {
            document.body.classList.remove('sidebar-closed');
            if (overlay) overlay.classList.remove('active');
        } else {
            document.body.classList.add('sidebar-closed');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeSidebar();
    });

    // ================== INITIAL STATE ==================
    if (window.innerWidth <= 900) {
        document.body.classList.add('sidebar-closed');
    } else {
        document.body.classList.remove('sidebar-closed');
    }

    // ================== FORM ELEMENTS ==================
    const form                 = document.getElementById('changePasswordForm');
    const newPasswordInput     = document.getElementById('newPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const matchError           = document.getElementById('matchError');
    const toggleButtons        = document.querySelectorAll('.toggle-password');
    const strengthBar          = document.getElementById('strengthBar');
    const strengthText         = document.getElementById('strengthText');

    // ================== PASSWORD TOGGLE ==================
    toggleButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const wrapper = this.closest('.input-wrapper');
            const input   = wrapper ? wrapper.querySelector('input') : null;
            if (!input) return;
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                if (icon) icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // ================== PASSWORD STRENGTH ==================
    if (newPasswordInput) {
        newPasswordInput.addEventListener('input', function () {
            const password = this.value;
            let strength = 0;
            if (password.length === 0) {
                if (strengthBar)  strengthBar.style.width = '0%';
                if (strengthText) strengthText.textContent = 'Password strength';
                return;
            }
            if (password.length > 5)        strength++;
            if (password.length > 8)        strength++;
            if (/[a-z]/.test(password))     strength++;
            if (/[A-Z]/.test(password))     strength++;
            if (/[0-9]/.test(password))     strength++;
            if (/[$@#&!]/.test(password))   strength++;
            updateStrengthUI(strength);
            validateMatch();
        });
    }

    // ================== MATCH CHECK ==================
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', validateMatch);
    }

    function validateMatch() {
        if (!confirmPasswordInput || !newPasswordInput || !matchError) return true;
        if (confirmPasswordInput.value.length === 0) {
            matchError.classList.remove('show-error');
            return true;
        }
        if (newPasswordInput.value !== confirmPasswordInput.value) {
            matchError.classList.add('show-error');
            return false;
        } else {
            matchError.classList.remove('show-error');
            return true;
        }
    }

    function updateStrengthUI(score) {
        if (!strengthBar || !strengthText) return;
        if (score <= 2) {
            strengthBar.style.width = '33%';
            strengthBar.style.backgroundColor = 'var(--danger)';
            strengthText.textContent = 'Weak';
        } else if (score <= 4) {
            strengthBar.style.width = '66%';
            strengthBar.style.backgroundColor = 'var(--warning)';
            strengthText.textContent = 'Medium';
        } else {
            strengthBar.style.width = '100%';
            strengthBar.style.backgroundColor = 'var(--success)';
            strengthText.textContent = 'Strong';
        }
    }

    // ================== FORM SUBMIT ==================
    if (form) {
        form.addEventListener('submit', (e) => {
            if (!validateMatch()) {
                e.preventDefault();
                return;
            }
            const submitBtn = form.querySelector('.submit-btn');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Updating...';
                submitBtn.style.opacity = '0.8';
            }
        });
    }

});
