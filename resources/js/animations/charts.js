import { ENTER, onFirstVisible, prepare } from './motion.js';

/** Animasi pada items dimulai bergantian ketika container terlihat. */
function playInSequence(container, items, keyframes, { stagger, ...options }) {
    const animations = [...items].map((item, index) =>
        prepare(item, keyframes, { ...ENTER, ...options, delay: 150 + index * stagger }),
    );
    onFirstVisible(container, () => animations.forEach((animation) => animation.play()));
}

export function animateCharts() {
    document.querySelectorAll('.chart__plot').forEach((plot) => {
        // Batang naik dari bawah. Bagian di luar SVG otomatis terpotong.
        playInSequence(plot, plot.querySelectorAll('rect'), { transform: ['translateY(100%)', 'none'] }, { stagger: 60, duration: 350 });
    });

    document.querySelectorAll('.donut').forEach((donut) => {
        playInSequence(donut, donut.querySelectorAll('.donut__slice'), { opacity: [0, 1], transform: ['scale(0.6)', 'none'] }, { stagger: 90 });
    });

    document.querySelectorAll('.segments').forEach((bar) => {
        playInSequence(bar, bar.querySelectorAll('.segments__item--filled'), { opacity: [0, 1], transform: ['scaleY(0)', 'none'] }, { stagger: 45, duration: 100 });
    });
}
