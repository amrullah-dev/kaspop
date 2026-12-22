import { openDialog } from './dialog.js';

export function initDeleteDialog() {
    const dialog = document.getElementById('delete-dialog');

    document.querySelectorAll('[data-delete-url]').forEach((button) => {
        button.addEventListener('click', () => {
            dialog.querySelector('form').action = button.dataset.deleteUrl;
            dialog.querySelector('[data-delete-label]').textContent = button.dataset.deleteName;
            openDialog(dialog);
        });
    });
}
