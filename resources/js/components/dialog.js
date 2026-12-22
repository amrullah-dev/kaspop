import { ENTER, EXIT, isMotionEnabled } from '../animations/motion.js';

export function openDialog(dialog) {
    dialog.showModal();

    if (!isMotionEnabled()) {
        return;
    }

    dialog.animate({ opacity: [0, 1], transform: ['translateY(24px) scale(0.96)', 'none'] }, ENTER);
    dialog.animate({ opacity: [0, 1] }, { ...ENTER, pseudoElement: '::backdrop' });
}

function closeDialog(dialog) {
    if (!isMotionEnabled()) {
        dialog.close();
        return;
    }

    const options = { ...EXIT, fill: 'forwards' };
    const animations = [
        dialog.animate({ opacity: [1, 0], transform: ['none', 'translateY(16px) scale(0.96)'] }, options),
        dialog.animate({ opacity: [1, 0] }, { ...options, pseudoElement: '::backdrop' }),
    ];

    // Timer, bukan event finish, supaya modal pasti tertutup walau browser sedang menahan frame.
    setTimeout(() => {
        dialog.close();
        animations.forEach((animation) => animation.cancel());
    }, EXIT.duration);
}

/** Tanda bahwa ada isian yang perlu diperbaiki. */
function shake(dialog) {
    if (!isMotionEnabled()) {
        return;
    }

    dialog.animate(
        { transform: ['none', 'translateX(-10px)', 'translateX(10px)', 'translateX(-6px)', 'translateX(6px)', 'none'] },
        { duration: 300 },
    );
}

export function initDialogs() {
    document.querySelectorAll('[data-dialog-open]').forEach((button) => {
        button.addEventListener('click', () => openDialog(document.getElementById(button.dataset.dialogOpen)));
    });

    document.querySelectorAll('[data-dialog-close]').forEach((button) => {
        button.addEventListener('click', () => closeDialog(button.closest('dialog')));
    });

    // Dibuka lagi oleh server ketika validasi gagal.
    const failedDialog = document.querySelector('dialog[data-open-on-load]');

    if (failedDialog) {
        failedDialog.showModal();
        shake(failedDialog);
    }
}
