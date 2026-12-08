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
});
