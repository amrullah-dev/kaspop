import { ENTER, onFirstVisible, prepare } from './motion.js';

const CARD_STAGGER = 60;

/** Kartu yang terlihat bersamaan muncul bergantian. */
export function animateCards() {
    document.querySelectorAll('[data-reveal]').forEach((card, index) => {
        const animation = prepare(
            card,
            { opacity: [0, 1], transform: ['translateY(24px)', 'none'] },
            { ...ENTER, delay: (index % 3) * CARD_STAGGER },
        );
        onFirstVisible(card, () => animation.play());
    });
}

export function animateToast() {
    document.querySelectorAll('.toast').forEach((toast) => {
        toast.animate(
            { transform: ['translateY(-80px)', 'translateY(6px)', 'none'] },
            { ...ENTER, duration: 300 },
        );
    });
}
