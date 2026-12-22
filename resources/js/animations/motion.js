/** Durasi dan easing mengikuti bagian Motion di design system: cepat dan mekanis. */
export const ENTER = { duration: 200, easing: 'cubic-bezier(0.2, 0, 0, 1)' };
export const EXIT = { duration: 150, easing: 'cubic-bezier(0.3, 0, 1, 1)' };

const STORAGE_KEY = 'kaspop-motion';

/**
 * Sengaja tidak mengikuti prefers-reduced-motion: di Windows, mode "best performance"
 * ikut mematikan animasi web. Pengguna memilih sendiri di halaman Pengaturan.
 */
export function isMotionEnabled() {
    return localStorage.getItem(STORAGE_KEY) !== 'off';
}

export function setMotionEnabled(isEnabled) {
    localStorage.setItem(STORAGE_KEY, isEnabled ? 'on' : 'off');
}

const callbacks = new WeakMap();
const observer = new IntersectionObserver((entries) => {
    entries
        .filter((entry) => entry.isIntersecting)
        .forEach(({ target }) => {
            observer.unobserve(target);
            callbacks.get(target)();
        });
}, { threshold: 0.15 });

/** Menjalankan callback sekali, saat elemen pertama kali terlihat di layar. */
export function onFirstVisible(element, callback) {
    callbacks.set(element, callback);
    observer.observe(element);
}

/** Menahan elemen di frame pertama sampai play() dipanggil, lalu melepasnya setelah selesai. */
export function prepare(element, keyframes, options) {
    const animation = element.animate(keyframes, { fill: 'both', ...options });
    animation.pause();
    animation.addEventListener('finish', () => animation.cancel());

    return animation;
}
