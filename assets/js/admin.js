(() => {
    const message = document.querySelector('[data-admin-message]');
    const announce = (text) => {
        if (message) {
            message.textContent = text;
        }
    };

    document.querySelectorAll('[data-update-order]').forEach((button) => {
        button.addEventListener('click', () => {
            const row = button.closest('[data-order-row]');
            const select = row && row.querySelector('[data-order-status]');

            if (!row || !select) {
                return;
            }

            const status = select.value.toLowerCase().replace(/\s+/g, '-');
            const statusBadge = select.closest('.admin-order-status');

            statusBadge.classList.forEach((className) => {
                if (className.indexOf('admin-order-status--') === 0) {
                    statusBadge.classList.remove(className);
                }
            });
            statusBadge.classList.add(`admin-order-status--${status}`);
            announce(`Order ${row.cells[0].textContent.trim()} updated in this view. Changes are not saved to a database.`);
        });
    });

    const modal = document.querySelector('[data-edit-modal]');
    const form = document.querySelector('[data-menu-edit-form]');

    if (!modal || !form) {
        return;
    }

    const nameInput = form.querySelector('[name="menu-name"]');
    const priceInput = form.querySelector('[name="menu-price"]');
    const fileInput = form.querySelector('[data-menu-image]');
    const preview = form.querySelector('[data-edit-image]');
    const closeButtons = modal.querySelectorAll('[data-close-edit]');
    let activeRow = null;
    let returnFocusTo = null;
    let pendingImageUrl = null;

    const closeModal = () => {
        modal.hidden = true;
        document.body.classList.remove('admin-modal-open');

        if (pendingImageUrl) {
            URL.revokeObjectURL(pendingImageUrl);
            pendingImageUrl = null;
        }

        form.reset();
        activeRow = null;

        if (returnFocusTo) {
            returnFocusTo.focus();
            returnFocusTo = null;
        }
    };

    document.querySelectorAll('[data-edit-menu]').forEach((button) => {
        button.addEventListener('click', () => {
            activeRow = button.closest('[data-menu-row]');

            if (!activeRow) {
                return;
            }

            returnFocusTo = button;
            nameInput.value = activeRow.querySelector('[data-menu-name]').textContent.trim();
            priceInput.value = activeRow.querySelector('[data-menu-price]').textContent.trim();
            preview.src = activeRow.querySelector('.admin-menu-table__pizza').src;
            fileInput.value = '';
            modal.hidden = false;
            document.body.classList.add('admin-modal-open');
            nameInput.focus();
        });
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    modal.querySelector('[data-trigger-upload]').addEventListener('click', () => {
        fileInput.click();
    });

    fileInput.addEventListener('change', () => {
        const file = fileInput.files && fileInput.files[0];

        if (!file) {
            return;
        }

        if (pendingImageUrl) {
            URL.revokeObjectURL(pendingImageUrl);
        }

        pendingImageUrl = URL.createObjectURL(file);
        preview.src = pendingImageUrl;
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        if (!activeRow || !form.reportValidity()) {
            return;
        }

        const name = nameInput.value.trim();
        const price = Number(priceInput.value);

        if (!name || !Number.isFinite(price) || price < 0) {
            return;
        }

        activeRow.querySelector('[data-menu-name]').textContent = name;
        activeRow.querySelector('[data-menu-price]').textContent = price.toFixed(2);

        if (pendingImageUrl) {
            const rowImage = activeRow.querySelector('.admin-menu-table__pizza');
            const previousImageUrl = rowImage.dataset.objectUrl;

            if (previousImageUrl) {
                URL.revokeObjectURL(previousImageUrl);
            }

            rowImage.src = pendingImageUrl;
            rowImage.dataset.objectUrl = pendingImageUrl;
            pendingImageUrl = null;
        }

        announce('Menu item updated in this view. Changes are not saved to a database.');
        closeModal();
    });

    document.querySelectorAll('[data-delete-menu]').forEach((button) => {
        button.addEventListener('click', () => {
            const row = button.closest('[data-menu-row]');

            if (!row) {
                return;
            }

            const name = row.querySelector('[data-menu-name]').textContent.trim();
            const objectUrl = row.querySelector('.admin-menu-table__pizza').dataset.objectUrl;

            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }

            row.remove();
            document.querySelectorAll('[data-menu-row]').forEach((menuRow, index) => {
                menuRow.cells[0].textContent = `${index + 1}.`;
            });
            announce(`${name} removed from this view. Changes are not saved to a database.`);
        });
    });

    modal.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeModal();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = Array.from(modal.querySelectorAll(
            'button:not([disabled]), input:not([disabled]):not([type="file"])',
        )).filter((element) => element.offsetWidth || element.offsetHeight);
        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
})();
