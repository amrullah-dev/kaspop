import { isMotionEnabled, setMotionEnabled } from '../animations/motion.js';
import { openDialog } from '../components/dialog.js';

export function initSettings() {
    const form = document.getElementById('category-form');

    if (!form) {
        return;
    }

    initMotionToggle();

    const dialog = form.closest('dialog');

    document.querySelectorAll('[data-category-create], [data-category-edit]').forEach((button) => {
        button.addEventListener('click', () => {
            fillForm(form, button.dataset);
            openDialog(dialog);
            form.elements.name.focus();
        });
    });
}

function initMotionToggle() {
    const toggle = document.getElementById('motion-toggle');

    toggle.checked = isMotionEnabled();
    toggle.addEventListener('change', () => {
        setMotionEnabled(toggle.checked);
        // Muat ulang supaya pilihan langsung terlihat.
        window.location.reload();
    });
}

/** Tanpa id berarti kategori baru. */
function fillForm(form, { url, id = '', type, heading, name = '', icon = 'category' }) {
    const { elements } = form;

    form.action = url;
    elements._method.disabled = id === '';
    elements.category_id.value = id;
    elements.type.value = type;
    elements.name.value = name;
    elements.icon.value = icon;
    form.querySelector('[data-category-heading]').textContent = heading;
    form.querySelectorAll('[data-field-error]').forEach((error) => error.remove());
}
