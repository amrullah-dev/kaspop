import { jump } from '../animations/mascot.js';
import { isMotionEnabled } from '../animations/motion.js';
import { openDialog } from '../components/dialog.js';
import { formatDigits } from '../components/rupiah-input.js';

export function initDashboard() {
    const form = document.getElementById('transaction-form');

    if (!form) {
        return;
    }

    initTransactionForm(form);
}

function initTransactionForm(form) {
    const dialog = form.closest('dialog');

    form.querySelectorAll('[name="type"]').forEach((input) => {
        input.addEventListener('change', () => {
            showTypePanels(dialog, input.value);

            if (isMotionEnabled()) {
                dialog.querySelectorAll('.dialog__mascot:not([hidden]) img').forEach(jump);
            }
        });
    });

    document.querySelectorAll('[data-transaction-create]').forEach((button) => {
        button.addEventListener('click', () => {
            fillForm(form, { url: form.dataset.storeUrl, type: 'expense', date: form.dataset.today });
            openDialog(dialog);
            form.elements.amount.focus();
        });
    });

    document.querySelectorAll('[data-transaction-edit]').forEach((button) => {
        button.addEventListener('click', () => {
            fillForm(form, button.dataset);
            openDialog(dialog);
        });
    });
}

/** Tanpa id berarti transaksi baru. */
function fillForm(form, { url, id = '', type, title = '', amount = '', category = '', date, note = '' }) {
    const { elements } = form;

    form.action = url;
    elements._method.disabled = id === '';
    elements.transaction_id.value = id;
    elements.type.value = type;
    elements.title.value = title;
    elements.amount.value = formatDigits(amount);
    elements.date.value = date;
    elements.note.value = note;

    form.querySelectorAll('[name="category_id"]').forEach((input) => {
        input.checked = input.value === category;

        const archivedOption = input.closest('[data-archived-category]');

        if (archivedOption) {
            archivedOption.hidden = !input.checked;
        }
    });
    form.querySelectorAll('[data-field-error]').forEach((error) => error.remove());
    showTypePanels(form.closest('dialog'), type);
}

/** Kategori jenis lain ikut dinonaktifkan supaya tidak terkirim. */
function showTypePanels(dialog, type) {
    dialog.querySelectorAll('[data-type-panel]').forEach((panel) => {
        const isActive = panel.dataset.typePanel === type;
        panel.hidden = !isActive;

        if (panel instanceof HTMLFieldSetElement) {
            panel.disabled = !isActive;
        }
    });
}
