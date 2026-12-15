import Chart from 'chart.js/auto';
document.addEventListener('DOMContentLoaded', () => {
    // Sidebar mobile
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openButton = document.querySelector('[data-sidebar-open]');
    const closeButton = document.querySelector('[data-sidebar-close]');

    if (sidebar && backdrop && openButton && closeButton) {
        const openSidebar = () => {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        };

        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };

        openButton.addEventListener('click', openSidebar);
        closeButton.addEventListener('click', closeSidebar);
        backdrop.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeSidebar();
            }
        });
    }

    // Login: show/hide password without changing form submission semantics.
    const passwordToggle = document.querySelector('[data-password-toggle]');
    const passwordInput = document.querySelector('[data-password-input]');

    if (passwordToggle && passwordInput) {
        const showIcon = passwordToggle.querySelector('[data-eye-show]');
        const hideIcon = passwordToggle.querySelector('[data-eye-hide]');

        passwordToggle.addEventListener('click', () => {
            const revealPassword = passwordInput.type === 'password';
            passwordInput.type = revealPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', String(revealPassword));
            passwordToggle.setAttribute(
                'aria-label',
                revealPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );

            if (showIcon) showIcon.hidden = revealPassword;
            if (hideIcon) hideIcon.hidden = !revealPassword;
            passwordInput.focus();
        });
    }

    // Give clear feedback while the browser submits the regular POST login form.
    const loginForm = document.querySelector('[data-login-form]');
    const loginSubmit = document.querySelector('[data-login-submit]');

    if (loginForm && loginSubmit) {
        loginForm.addEventListener('submit', () => {
            if (!loginForm.checkValidity()) return;

            loginSubmit.disabled = true;
            loginSubmit.setAttribute('aria-busy', 'true');

            const submitLabel = loginSubmit.querySelector('[data-submit-label]');
            const submitSpinner = loginSubmit.querySelector('[data-submit-spinner]');
            const submitArrow = loginSubmit.querySelector('.st-login-submit-arrow');

            if (submitLabel) submitLabel.textContent = 'Memproses...';
            if (submitSpinner) submitSpinner.hidden = false;
            if (submitArrow) submitArrow.hidden = true;
        });
    }

    // Menampilkan pilihan penerima yang sesuai.
    const recipientType = document.querySelector('[data-recipient-type]');

    if (recipientType) {
        const updateRecipientFields = () => {
            document.querySelectorAll('[data-recipient-section]').forEach((section) => {
                const active = section.dataset.recipientSection === recipientType.value;
                const select = section.querySelector('select');

                section.hidden = !active;

                if (select) {
                    select.disabled = !active;
                    select.required = active;
                }
            });
        };

        recipientType.addEventListener('change', updateRecipientFields);
        updateRecipientFields();
    }

    // Master Data dropdown: close when clicking outside or pressing Escape.
    const masterDataMenus = Array.from(document.querySelectorAll('[data-master-data-menu]'));

    if (masterDataMenus.length) {
        document.addEventListener('click', (event) => {
            masterDataMenus.forEach((menu) => {
                if (menu.open && !menu.contains(event.target)) {
                    menu.open = false;
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;

            masterDataMenus.forEach((menu) => {
                if (menu.open) {
                    menu.open = false;
                    menu.querySelector('summary')?.focus();
                }
            });
        });

        masterDataMenus.forEach((menu) => {
            menu.addEventListener('toggle', () => {
                if (!menu.open) return;

                masterDataMenus.forEach((otherMenu) => {
                    if (otherMenu !== menu) otherMenu.open = false;
                });
            });
        });
    }
});
<<<<<<< Updated upstream

// Normalize Indonesian mobile numbers for Office Boy and Tenant PIC fields.
const normalizeIndonesianMobileInput = (input) => {
    let digits = input.value.replace(/\D/g, '');

    if (digits.startsWith('62')) {
        digits = digits.slice(2);
    }

    if (digits.startsWith('0')) {
        digits = digits.slice(1);
    }

    input.value = digits.slice(0, 12);
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-indonesia-mobile-phone]').forEach((input) => {
        normalizeIndonesianMobileInput(input);
    });
});

document.addEventListener('input', (event) => {
    const input = event.target.closest('[data-indonesia-mobile-phone]');

    if (!input) return;

    normalizeIndonesianMobileInput(input);
});
=======
document.querySelectorAll('canvas[data-chart]').forEach((c) => new Chart(c, JSON.parse(c.dataset.chart)));
>>>>>>> Stashed changes
