const COIN_COUNT = 10;

export function jump(element) {
    element.animate(
        { transform: ['none', 'translateY(-18px) rotate(-3deg)', 'none', 'translateY(-6px)', 'none'] },
        { duration: 400, easing: 'ease-out' },
    );
}

/** Maskot bergerak naik turun bertahap seperti sprite game, dan melompat saat diklik. */
export function animateMascot() {
    document.querySelectorAll('[data-mascot-idle]').forEach((mascot) => {
        mascot.animate(
            { transform: ['none', 'translateY(-4px)', 'none'] },
            { duration: 1600, iterations: Infinity, easing: 'steps(2)' },
        );

        mascot.addEventListener('click', () => {
            jump(mascot);

            if (mascot.hasAttribute('data-mascot-coins')) {
                tossCoins(mascot.parentElement);
            }
        });
    });
}

function tossCoins(container) {
    for (let index = 0; index < COIN_COUNT; index += 1) {
        const coin = document.createElement('i');
        coin.className = 'coin';
        coin.setAttribute('aria-hidden', 'true');
        container.append(coin);

        const x = (Math.random() - 0.5) * 240;
        const peak = -60 - Math.random() * 70;
        const animation = coin.animate(
            [
                { transform: 'translate(0, 0)', easing: 'ease-out' },
                { transform: `translate(${x / 2}px, ${peak}px)`, opacity: 1, easing: 'ease-in' },
                { transform: `translate(${x * 0.9}px, 70px)`, opacity: 1, offset: 0.85 },
                { transform: `translate(${x}px, 130px)`, opacity: 0 },
            ],
            { duration: 700 + Math.random() * 300 },
        );
        animation.addEventListener('finish', () => coin.remove());
    }
}
