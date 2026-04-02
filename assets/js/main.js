/**
 * SkillPro Institute - Main JavaScript
 * File: assets/js/main.js
 * Description: Handles navbar scroll effects, mobile menu, form validation,
 *              course search/filter, animations, and UI interactions.
 */

'use strict';

/* =============================================================
   1. NAVBAR
============================================================= */
(function initNavbar() {
    const navbar    = document.getElementById('navbar');
    const navToggle = document.getElementById('navToggle');
    const navMenu   = document.getElementById('navMenu');

    // Add shadow when scrolled
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });
    }

    // Mobile hamburger toggle
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navToggle.classList.toggle('open');
            navMenu.classList.toggle('open');
        });

        // Close nav when a link is clicked (mobile)
        navMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navToggle.classList.remove('open');
                navMenu.classList.remove('open');
            });
        });
    }
})();

/* =============================================================
   2. COURSE SEARCH & FILTER (Courses Page)
============================================================= */
(function initCourseFilter() {
    const searchInput    = document.getElementById('courseSearch');
    const categoryFilter = document.getElementById('categoryFilter');
    const durationFilter = document.getElementById('durationFilter');
    const instructorFilter = document.getElementById('instructorFilter');
    const courseCards    = document.querySelectorAll('.course-card-wrap');
    const noResults      = document.getElementById('noResults');
    const resultCount    = document.getElementById('resultCount');

    if (!searchInput && !categoryFilter) return; // not on courses page

    /**
     * Filter cards based on current input values.
     */
    function filterCourses() {
        const query      = (searchInput?.value || '').toLowerCase().trim();
        const category   = (categoryFilter?.value  || '').toLowerCase();
        const duration   = (durationFilter?.value   || '').toLowerCase();
        const instructor = (instructorFilter?.value || '').toLowerCase();

        let visible = 0;

        courseCards.forEach(wrap => {
            const title      = (wrap.dataset.title      || '').toLowerCase();
            const cat        = (wrap.dataset.category   || '').toLowerCase();
            const dur        = (wrap.dataset.duration   || '').toLowerCase();
            const instr      = (wrap.dataset.instructor || '').toLowerCase();
            const desc       = (wrap.dataset.desc       || '').toLowerCase();

            const matchSearch     = !query      || title.includes(query)    || desc.includes(query)  || cat.includes(query);
            const matchCategory   = !category   || cat.includes(category);
            const matchDuration   = !duration   || dur.includes(duration);
            const matchInstructor = !instructor || instr.includes(instructor);

            const show = matchSearch && matchCategory && matchDuration && matchInstructor;
            wrap.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (resultCount) resultCount.textContent = `${visible} course${visible !== 1 ? 's' : ''} found`;
        if (noResults)   noResults.style.display = visible === 0 ? 'block' : 'none';
    }

    // Debounce helper for search input
    function debounce(fn, delay = 300) {
        let timer;
        return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), delay); };
    }

    if (searchInput)    searchInput.addEventListener('input',  debounce(filterCourses));
    if (categoryFilter) categoryFilter.addEventListener('change', filterCourses);
    if (durationFilter) durationFilter.addEventListener('change', filterCourses);
    if (instructorFilter) instructorFilter.addEventListener('change', filterCourses);
})();

/* =============================================================
   3. FORM VALIDATION
============================================================= */

/**
 * Show an inline error below a form field.
 *
 * @param {HTMLElement} field   The input element
 * @param {string}      message Error text
 */
function showFieldError(field, message) {
    field.classList.add('is-invalid');
    field.classList.remove('is-valid');
    let errEl = field.parentElement.querySelector('.form-error');
    if (!errEl) {
        errEl = document.createElement('p');
        errEl.className = 'form-error';
        field.parentElement.appendChild(errEl);
    }
    errEl.textContent = message;
}

/**
 * Clear the inline error for a form field.
 *
 * @param {HTMLElement} field
 */
function clearFieldError(field) {
    field.classList.remove('is-invalid');
    field.classList.add('is-valid');
    const errEl = field.parentElement.querySelector('.form-error');
    if (errEl) errEl.remove();
}

/**
 * Generic required-field check.
 *
 * @param {HTMLElement} field
 * @param {string}      label  Human-readable field name
 * @returns {boolean}
 */
function validateRequired(field, label) {
    if (!field.value.trim()) {
        showFieldError(field, `${label} is required.`);
        return false;
    }
    clearFieldError(field);
    return true;
}

/**
 * Email format validation.
 *
 * @param {HTMLElement} field
 * @returns {boolean}
 */
function validateEmail(field) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!field.value.trim()) { showFieldError(field, 'Email address is required.'); return false; }
    if (!re.test(field.value.trim())) { showFieldError(field, 'Please enter a valid email address.'); return false; }
    clearFieldError(field);
    return true;
}

/**
 * Password strength validation (min 8 chars, 1 upper, 1 digit).
 *
 * @param {HTMLElement} field
 * @returns {boolean}
 */
function validatePassword(field) {
    const val = field.value;
    if (!val) { showFieldError(field, 'Password is required.'); return false; }
    if (val.length < 8) { showFieldError(field, 'Password must be at least 8 characters.'); return false; }
    if (!/[A-Z]/.test(val)) { showFieldError(field, 'Password must contain at least one uppercase letter.'); return false; }
    if (!/[0-9]/.test(val)) { showFieldError(field, 'Password must contain at least one number.'); return false; }
    clearFieldError(field);
    return true;
}

/* ── Registration Form ─────────────────────────────────────── */
(function initRegisterForm() {
    const form = document.getElementById('registerForm');
    if (!form) return;

    const name     = form.querySelector('#name');
    const email    = form.querySelector('#email');
    const password = form.querySelector('#password');
    const confirm  = form.querySelector('#confirm_password');

    // Live validation as the user types
    [name, email, password, confirm].forEach(field => {
        if (field) {
            field.addEventListener('blur', () => {
                if (field === name)     validateRequired(name,  'Full name');
                if (field === email)    validateEmail(email);
                if (field === password) validatePassword(password);
                if (field === confirm)  validateConfirmPassword();
            });
        }
    });

    function validateConfirmPassword() {
        if (!confirm.value) { showFieldError(confirm, 'Please confirm your password.'); return false; }
        if (confirm.value !== password.value) { showFieldError(confirm, 'Passwords do not match.'); return false; }
        clearFieldError(confirm);
        return true;
    }

    form.addEventListener('submit', (e) => {
        let valid = true;
        if (!validateRequired(name,  'Full name'))  valid = false;
        if (!validateEmail(email))                  valid = false;
        if (!validatePassword(password))            valid = false;
        if (!validateConfirmPassword())             valid = false;

        if (!valid) {
            e.preventDefault();
            form.querySelector('.form-error')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            // Disable submit to prevent double submission
            const btn = form.querySelector('[type="submit"]');
            if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...'; }
        }
    });
})();

/* ── Login Form ────────────────────────────────────────────── */
(function initLoginForm() {
    const form = document.getElementById('loginForm');
    if (!form) return;

    const email    = form.querySelector('#email');
    const password = form.querySelector('#password');

    form.addEventListener('submit', (e) => {
        let valid = true;
        if (!validateEmail(email))              valid = false;
        if (!validateRequired(password, 'Password')) valid = false;

        if (!valid) {
            e.preventDefault();
        } else {
            const btn = form.querySelector('[type="submit"]');
            if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...'; }
        }
    });
})();

/* ── Inquiry / Contact Form ────────────────────────────────── */
(function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        const name    = form.querySelector('#name');
        const email   = form.querySelector('#email');
        const message = form.querySelector('#message');

        let valid = true;
        if (!validateRequired(name,    'Name'))    valid = false;
        if (!validateEmail(email))                 valid = false;
        if (!validateRequired(message, 'Message')) valid = false;

        if (!valid) {
            e.preventDefault();
        } else {
            const btn = form.querySelector('[type="submit"]');
            if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...'; }
        }
    });
})();

/* ── Add/Edit Course Form ──────────────────────────────────── */
(function initCourseForm() {
    const form = document.getElementById('courseForm');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        const title    = form.querySelector('#title');
        const category = form.querySelector('#category');
        const duration = form.querySelector('#duration');
        const fee      = form.querySelector('#fee');

        let valid = true;
        if (!validateRequired(title,    'Course title'))    valid = false;
        if (!validateRequired(category, 'Category'))        valid = false;
        if (!validateRequired(duration, 'Duration'))        valid = false;
        if (fee && parseFloat(fee.value) < 0) { showFieldError(fee, 'Fee cannot be negative.'); valid = false; }

        if (!valid) e.preventDefault();
    });
})();

/* =============================================================
   4. DELETE CONFIRMATION
============================================================= */
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    if (!confirm(btn.dataset.confirm || 'Are you sure you want to delete this item?')) {
        e.preventDefault();
    }
});

/* =============================================================
   5. SCROLL ANIMATION (Intersection Observer)
============================================================= */
(function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.card, .feature-card, .stat-card, .notice-card, .kpi-card').forEach(el => {
        observer.observe(el);
    });
})();

/* =============================================================
   6. COUNTER ANIMATION (Stat numbers)
============================================================= */
(function initCounters() {
    const counters = document.querySelectorAll('[data-count]');
    if (!counters.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el  = entry.target;
            const end = parseInt(el.dataset.count, 10);
            let current = 0;
            const step = Math.ceil(end / 60);
            const timer = setInterval(() => {
                current = Math.min(current + step, end);
                el.textContent = current.toLocaleString() + (el.dataset.suffix || '');
                if (current >= end) clearInterval(timer);
            }, 24);
            observer.unobserve(el);
        });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
})();

/* =============================================================
   7. AUTO-DISMISS ALERTS
============================================================= */
(function initAlertDismiss() {
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .5s ease, transform .5s ease';
            alert.style.opacity    = '0';
            alert.style.transform  = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
})();

/* =============================================================
   8. PASSWORD TOGGLE VISIBILITY
============================================================= */
(function initPasswordToggle() {
    document.querySelectorAll('[data-toggle-password]').forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.togglePassword;
            const input = document.getElementById(targetId);
            if (!input) return;
            const isText = input.type === 'text';
            input.type = isText ? 'password' : 'text';
            btn.querySelector('i').className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
        });
    });
})();

/* =============================================================
   9. TABLE ROW HIGHLIGHT (Admin Tables)
============================================================= */
document.querySelectorAll('table tbody tr').forEach(row => {
    row.style.cursor = 'default';
    row.addEventListener('mouseenter', () => row.style.background = 'var(--gray-50)');
    row.addEventListener('mouseleave', () => row.style.background = '');
});
