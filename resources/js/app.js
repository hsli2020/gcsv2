import { initProjectMapPage } from './project-map';

document.addEventListener('DOMContentLoaded', () => {
    initProjectMapPage();

    const dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));
    const mobileToggle = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    const closeDropdown = (dropdown) => {
        const toggle = dropdown.querySelector('[data-dropdown-toggle]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        const chevron = dropdown.querySelector('[data-dropdown-chevron]');

        if (menu) {
            menu.classList.add('hidden');
        }

        if (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        }

        if (chevron) {
            chevron.classList.remove('rotate-180');
        }
    };

    const closeAllDropdowns = (except = null) => {
        dropdowns.forEach((dropdown) => {
            if (dropdown !== except) {
                closeDropdown(dropdown);
            }
        });
    };

    dropdowns.forEach((dropdown) => {
        const toggle = dropdown.querySelector('[data-dropdown-toggle]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        const chevron = dropdown.querySelector('[data-dropdown-chevron]');

        if (! toggle || ! menu) {
            return;
        }

        toggle.addEventListener('click', (event) => {
            event.stopPropagation();

            const isHidden = menu.classList.contains('hidden');
            closeAllDropdowns(dropdown);

            if (isHidden) {
                menu.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
                chevron?.classList.add('rotate-180');
            } else {
                closeDropdown(dropdown);
            }
        });
    });

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', ! isHidden);
            mobileToggle.setAttribute('aria-expanded', String(isHidden));
        });
    }

    document.addEventListener('click', (event) => {
        const target = event.target;

        if (! (target instanceof Element) || ! target.closest('[data-dropdown]')) {
            closeAllDropdowns();
        }
    });

    const confirmModal = document.querySelector('[data-confirm-modal]');
    const confirmBackdrop = confirmModal?.querySelector('[data-confirm-backdrop]');
    const confirmTitle = confirmModal?.querySelector('[data-confirm-title]');
    const confirmMessage = confirmModal?.querySelector('[data-confirm-message]');
    const confirmCancel = confirmModal?.querySelector('[data-confirm-cancel]');
    const confirmAccept = confirmModal?.querySelector('[data-confirm-accept]');

    let pendingConfirmForm = null;
    let lastFocusedBeforeModal = null;

    const closeConfirmModal = () => {
        if (! confirmModal || confirmModal.classList.contains('hidden')) {
            return;
        }

        confirmModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        pendingConfirmForm = null;

        if (lastFocusedBeforeModal instanceof HTMLElement) {
            lastFocusedBeforeModal.focus();
        }

        lastFocusedBeforeModal = null;
    };

    const openConfirmModal = (form) => {
        if (! confirmModal) {
            return;
        }

        pendingConfirmForm = form;
        lastFocusedBeforeModal = document.activeElement;

        if (confirmTitle) {
            confirmTitle.textContent = form.getAttribute('data-confirm-title') || 'Confirm Action';
        }

        if (confirmMessage) {
            confirmMessage.textContent = form.getAttribute('data-confirm') || 'Are you sure you want to continue?';
        }

        if (confirmAccept) {
            confirmAccept.textContent = form.getAttribute('data-confirm-button') || 'Confirm';
        }

        confirmModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        confirmCancel?.focus();
    };

    confirmCancel?.addEventListener('click', closeConfirmModal);
    confirmBackdrop?.addEventListener('click', closeConfirmModal);

    confirmAccept?.addEventListener('click', () => {
        const formToSubmit = pendingConfirmForm;
        closeConfirmModal();

        if (formToSubmit) {
            formToSubmit.dataset.confirmed = 'true';
            formToSubmit.submit();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeConfirmModal();
            closeAllDropdowns();

            if (mobileMenu && mobileToggle) {
                mobileMenu.classList.add('hidden');
                mobileToggle.setAttribute('aria-expanded', 'false');
            }
        }
    });

    document.querySelectorAll('[data-toggle-target]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-toggle-target');
            const target = targetId ? document.getElementById(targetId) : null;

            if (! target) {
                return;
            }

            const isHidden = target.classList.contains('hidden');
            target.classList.toggle('hidden', ! isHidden);

            document.querySelectorAll(`[data-toggle-target="${targetId}"][aria-expanded]`).forEach((trigger) => {
                trigger.setAttribute('aria-expanded', String(isHidden));
            });

            if (isHidden) {
                target.querySelector('input, select, textarea')?.focus();
            }
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }

            const message = form.getAttribute('data-confirm');

            if (message && confirmModal) {
                event.preventDefault();
                openConfirmModal(form);
            }
        });
    });

    document.querySelectorAll('table[data-sortable-table]').forEach((table) => {
        const tbody = table.querySelector('tbody');
        const headers = Array.from(table.querySelectorAll('th[data-sort-col]'));

        if (! tbody || headers.length === 0) {
            return;
        }

        headers.forEach((header) => {
            header.addEventListener('click', () => {
                const colIndex = Number(header.dataset.sortCol);
                const sortType = header.dataset.sortType || 'text';
                const currentDir = header.dataset.sortDir === 'asc' ? 'desc' : 'asc';

                headers.forEach((h) => {
                    delete h.dataset.sortDir;
                    h.removeAttribute('aria-sort');
                });

                header.dataset.sortDir = currentDir;
                header.setAttribute('aria-sort', currentDir === 'asc' ? 'ascending' : 'descending');

                const rows = Array.from(tbody.querySelectorAll('tr')).filter((tr) => tr.children.length > colIndex);

                rows.sort((rowA, rowB) => {
                    const cellA = rowA.children[colIndex];
                    const cellB = rowB.children[colIndex];
                    const valA = cellA?.dataset.sortValue ?? cellA?.textContent?.trim() ?? '';
                    const valB = cellB?.dataset.sortValue ?? cellB?.textContent?.trim() ?? '';

                    let comparison = 0;

                    if (sortType === 'number') {
                        comparison = Number(valA) - Number(valB);
                    } else {
                        comparison = String(valA).localeCompare(String(valB));
                    }

                    return currentDir === 'asc' ? comparison : -comparison;
                });

                rows.forEach((row) => tbody.appendChild(row));
            });
        });
    });

    document.querySelectorAll('[data-sync-input]').forEach((source) => {
        const targetId = source.getAttribute('data-sync-input');
        const target = targetId ? document.getElementById(targetId) : null;

        if (! target) {
            return;
        }

        const syncValue = () => {
            target.value = source.value;
        };

        source.addEventListener('change', syncValue);
        source.addEventListener('input', syncValue);
    });

    document.querySelectorAll('[data-table-filter]').forEach((input) => {
        const tableId = input.getAttribute('data-table-filter');
        const table = tableId ? document.getElementById(tableId) : null;

        if (! table) {
            return;
        }

        const rows = Array.from(table.querySelectorAll('tbody tr[data-filter-row]'));
        const emptyRow = table.querySelector('tbody tr[data-filter-empty]');

        input.addEventListener('input', () => {
            const query = (input.value || '').trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach((row) => {
                const hay = row.getAttribute('data-filter-row') || '';
                const matches = query === '' || hay.includes(query);
                row.classList.toggle('hidden', ! matches);

                if (matches) {
                    visibleCount += 1;
                }
            });

            if (emptyRow) {
                emptyRow.classList.toggle('hidden', visibleCount > 0);
            }
        });
    });

    const setAccordionState = (panelId, open) => {
        const panel = document.getElementById(panelId);

        if (! panel) {
            return;
        }

        panel.classList.toggle('hidden', ! open);

        document.querySelectorAll(`[data-accordion-toggle="${panelId}"]`).forEach((trigger) => {
            if (trigger.hasAttribute('aria-expanded')) {
                trigger.setAttribute('aria-expanded', String(open));
            }

            trigger.querySelector('[data-accordion-chevron]')?.classList.toggle('rotate-90', open);
        });
    };

    document.querySelectorAll('[data-accordion-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const panelId = button.getAttribute('data-accordion-toggle');
            const panel = panelId ? document.getElementById(panelId) : null;

            if (! panel) {
                return;
            }

            setAccordionState(panelId, panel.classList.contains('hidden'));
        });
    });

    document.querySelectorAll('[data-accordion-expand-all]').forEach((button) => {
        button.addEventListener('click', () => {
            const containerId = button.getAttribute('data-accordion-expand-all');
            const container = containerId ? document.getElementById(containerId) : null;

            container?.querySelectorAll('[data-accordion-panel]').forEach((panel) => {
                if (panel.id) {
                    setAccordionState(panel.id, true);
                }
            });
        });
    });

    document.querySelectorAll('[data-accordion-collapse-all]').forEach((button) => {
        button.addEventListener('click', () => {
            const containerId = button.getAttribute('data-accordion-collapse-all');
            const container = containerId ? document.getElementById(containerId) : null;

            container?.querySelectorAll('[data-accordion-panel]').forEach((panel) => {
                if (panel.id) {
                    setAccordionState(panel.id, false);
                }
            });
        });
    });

    document.querySelectorAll('[data-alert-group-filter]').forEach((input) => {
        const tableId = input.getAttribute('data-alert-group-filter');
        const table = tableId ? document.getElementById(tableId) : null;

        if (! table) {
            return;
        }

        const groups = Array.from(table.querySelectorAll('tbody[data-alert-group]'));
        const emptyBody = table.querySelector('tbody[data-alert-group-empty]');

        input.addEventListener('input', () => {
            const query = (input.value || '').trim().toLowerCase();
            let visibleCount = 0;

            groups.forEach((group) => {
                const hay = group.getAttribute('data-alert-group') || '';
                const matches = query === '' || hay.includes(query);
                group.classList.toggle('hidden', ! matches);

                if (matches) {
                    visibleCount += 1;
                }
            });

            if (emptyBody) {
                emptyBody.classList.toggle('hidden', visibleCount > 0);
            }
        });
    });
});
