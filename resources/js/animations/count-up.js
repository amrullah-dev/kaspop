import { onFirstVisible } from './motion.js';

const DURATION = 600;

/** Menghitung dari nol ke angka di dalam teks, misalnya "-Rp 1.650.000" atau "74,6%". */
export function animateNumbers() {
    document.querySelectorAll('[data-count-up]').forEach((element) => {
        const finalText = element.textContent.trim();
        const match = finalText.match(/\d[\d.]*(?:,(\d+))?/);
        const target = match ? Number(match[0].replaceAll('.', '').replace(',', '.')) : 0;

        if (target === 0) {
            return;
        }

        const decimals = match[1]?.length ?? 0;
        const formatter = new Intl.NumberFormat('id-ID', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
        const render = (value) => {
            element.textContent = finalText.replace(match[0], formatter.format(value));
        };

        render(0);
        onFirstVisible(element, () => {
            const start = performance.now();

            requestAnimationFrame(function tick(now) {
                const progress = Math.min(1, Math.max(0, (now - start) / DURATION));

                if (progress === 1) {
                    element.textContent = finalText;
                    return;
                }

                render(target * (1 - (1 - progress) ** 3));
                requestAnimationFrame(tick);
            });
        });
    });
}
