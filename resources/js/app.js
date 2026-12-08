import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // Public mobile navbar toggle
    const mobileNavToggle = document.querySelector('[data-mobile-nav-toggle]');
    const mobileNav = document.querySelector('[data-mobile-nav]');

    if (mobileNavToggle && mobileNav) {
        mobileNavToggle.addEventListener('click', () => {
            mobileNav.classList.toggle('hidden');
        });
    }

    // Admin mobile sidebar toggle
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    const sidebar = document.querySelector('[data-admin-sidebar]');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('hidden');
        });
    }

    // Repeatable fields for admin scholarship form (documents and steps)
    document.querySelectorAll('[data-repeater]').forEach((container) => {
        const list = container.querySelector('[data-repeater-list]');
        const template = container.querySelector('template[data-repeater-template]');
        const addButton = container.querySelector('[data-repeater-add]');

        if (!list || !template || !addButton) {
            return;
        }

        let nextIndex = Number(container.dataset.nextIndex || list.children.length);

        addButton.addEventListener('click', () => {
            const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex));
            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const row = wrapper.firstElementChild;

            if (row) {
                const orderInput = row.querySelector('[data-sort-order]');
                if (orderInput && !orderInput.value) {
                    orderInput.value = String(list.children.length + 1);
                }
                list.appendChild(row);
                nextIndex += 1;
            }
        });

        list.addEventListener('click', (event) => {
            const removeBtn = event.target.closest('[data-repeater-remove]');
            if (!removeBtn) {
                return;
            }
            const row = removeBtn.closest('[data-repeater-item]');
            if (row) {
                row.remove();
            }
        });
    });

    // Deadline type toggle (fixed vs rolling / varies)
    const deadlineTypeSelect = document.querySelector('[data-deadline-type]');
    const deadlineFieldWrapper = document.querySelector('[data-deadline-wrapper]');
    const deadlineInput = document.querySelector('[data-deadline-input]');

    if (deadlineTypeSelect && deadlineFieldWrapper && deadlineInput) {
        const syncDeadlineVisibility = () => {
            const isFixed = deadlineTypeSelect.value === 'fixed';
            deadlineFieldWrapper.classList.toggle('opacity-50', !isFixed);
            deadlineInput.disabled = !isFixed;
            if (!isFixed) {
                deadlineInput.value = '';
            }
        };

        deadlineTypeSelect.addEventListener('change', syncDeadlineVisibility);
        syncDeadlineVisibility();
    }

    // Live deadline countdown on scholarship detail page
    document.querySelectorAll('[data-countdown]').forEach((el) => {
        const targetIso = el.dataset.countdown;
        if (!targetIso) {
            return;
        }

        const targetDate = new Date(targetIso);
        if (Number.isNaN(targetDate.getTime())) {
            return;
        }

        const updateCountdown = () => {
            const diffMs = targetDate.getTime() - Date.now();
            if (diffMs <= 0) {
                el.textContent = 'Deadline passed';
                return;
            }

            const totalHours = Math.floor(diffMs / (1000 * 60 * 60));
            const days = Math.floor(totalHours / 24);
            const hours = totalHours % 24;

            el.textContent = days > 0 ? `${days}d ${hours}h remaining` : `${hours}h remaining`;
        };

        updateCountdown();
        setInterval(updateCountdown, 60000);
    });

    // Mobile scholarship filter drawer toggle
    const filterToggle = document.querySelector('[data-filter-toggle]');
    const filterPanel = document.querySelector('[data-filter-panel]');

    if (filterToggle && filterPanel) {
        filterToggle.addEventListener('click', () => {
            filterPanel.classList.toggle('hidden');
        });
    }

    // Print checklist button
    document.querySelectorAll('[data-print-trigger]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });
});
