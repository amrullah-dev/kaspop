/** 1500000 menjadi 1.500.000. Karakter selain angka dibuang. */
export function formatDigits(value) {
    const digits = String(value).replace(/\D/g, '').replace(/^0+/, '');

    return digits.replace(/\B(?=(\d{3})+$)/g, '.');
}

export function initRupiahInputs() {
    document.querySelectorAll('[data-rupiah-input]').forEach((input) => {
        input.value = formatDigits(input.value);

        input.addEventListener('input', () => {
            // Pertahankan posisi kursor dihitung dari kanan, supaya edit di tengah angka tidak melompat.
            const fromEnd = input.value.length - input.selectionStart;
            input.value = formatDigits(input.value);
            const position = Math.max(0, input.value.length - fromEnd);
            input.setSelectionRange(position, position);
        });
    });
}
